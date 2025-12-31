<?php

namespace App\Services\Chatbot;

use App\Support\Chatbot\KnowledgeBase;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ChatbotService
{
    public function __construct(
        private readonly HttpFactory $http
    ) {
    }

    public function respond(string $message, array $history = []): string
    {
        if (! config('chatbot.enabled')) {
            return 'Our live assistant is offline at the moment. Please use the contact form and we will reply shortly.';
        }

        $provider = config('chatbot.provider', 'openai');
        return match ($provider) {
            'openai' => $this->askOpenAi($message, $history),
            default => 'I am still learning how to answer that. Could you reach us via the contact page instead?',
        };
    }

    protected function askOpenAi(string $message, array $history): string
    {
        $apiKey = config('chatbot.openai.api_key');
        if (empty($apiKey)) {
            return 'The assistant is not fully configured yet. Please email info@belfortech.dev meanwhile.';
        }

        $endpoint = config('chatbot.openai.endpoint') . '/chat/completions';
        $messages = $this->prepareMessages($message, $history);

        try {
            $response = $this->http
                ->timeout((int) config('chatbot.openai.timeout', 20))
                ->withToken($apiKey)
                ->acceptJson()
                ->post($endpoint, [
                    'model' => config('chatbot.openai.model'),
                    'messages' => $messages,
                    'temperature' => (float) config('chatbot.openai.temperature', 0.3),
                    'max_tokens' => (int) config('chatbot.openai.max_tokens', 400),
                ])
                ->throw();
        } catch (RequestException $exception) {
            Log::warning('Chatbot request failed', [
                'provider' => 'openai',
                'message' => $exception->getMessage(),
            ]);

            return 'I could not reach our AI right now. Please try again in a moment or send us a message.';
        }

        $choices = $response->json('choices', []);
        $content = Arr::get($choices, '0.message.content');

        return trim($content ?? 'Thanks for reaching out! A human teammate will follow up with you soon.');
    }

    protected function prepareMessages(string $message, array $history): array
    {
        $messages = [
            [
                'role' => 'system',
                'content' => $this->buildSystemPrompt(),
            ],
        ];

        $history = collect($history)
            ->whereIn('role', ['user', 'assistant'])
            ->map(fn ($item) => [
                'role' => $item['role'],
                'content' => (string) $item['content'],
            ])
            ->take((int) config('chatbot.max_history', 6));

        $messages = array_merge($messages, $history->all());

        $hasDomainContext = false;
        if ($context = KnowledgeBase::buildContext($message)) {
            $messages[] = [
                'role' => 'system',
                'content' => "Relevant site knowledge to consider when answering:\n" . $context,
            ];
            $hasDomainContext = true;
        }

        if (! $hasDomainContext && ($webContext = $this->buildWebSearchContext($message))) {
            $messages[] = [
                'role' => 'system',
                'content' => "Live web search knowledge (verify sources, never include harmful guidance):\n" . $webContext,
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $message,
        ];

        return $messages;
    }

    protected function buildSystemPrompt(): string
    {
        $basePrompt = config('chatbot.system_prompt');

        $contactDetails = config('contact.details', []);
        $contactParts = [];

        if (! empty($contactDetails['address'])) {
            $contactParts[] = 'Office address: ' . $contactDetails['address'] . '.';
        }

        $emails = collect($contactDetails['emails'] ?? [])->filter()->implode(', ');
        if ($emails) {
            $contactParts[] = 'Official emails: ' . $emails . '.';
        }

        $phones = collect($contactDetails['phones'] ?? [])->filter()->implode(', ');
        if ($phones) {
            $contactParts[] = 'Phone contacts: ' . $phones . '.';
        }

        if ($contactParts) {
            $basePrompt .= ' When users ask for contact, always share this information: ' . implode(' ', $contactParts);
        }

        $basePrompt .= ' Decline any request for harmful, violent, or illegal instructions, and keep all responses safe and responsible.';

        return $basePrompt;
    }

    protected function buildWebSearchContext(string $message): ?string
    {
        if (! $this->isSearchEnabled() || ! $this->shouldUseWebSearch($message)) {
            return null;
        }

        $results = $this->performWebSearch($message);
        if (empty($results)) {
            return null;
        }

        return collect($results)
            ->take((int) Arr::get(config('chatbot.search', []), 'max_results', 4))
            ->map(function (array $result, int $index): string {
                $title = $result['title'] ?? 'Untitled';
                $snippet = $result['snippet'] ?? 'No summary available.';
                $url = $result['url'] ?? '';

                return sprintf(
                    "%d. %s\nSummary: %s\nSource: %s",
                    $index + 1,
                    $title,
                    $snippet,
                    $url
                );
            })
            ->implode("\n\n");
    }

    protected function isSearchEnabled(): bool
    {
        return (bool) Arr::get(config('chatbot.search', []), 'enabled', false);
    }

    protected function shouldUseWebSearch(string $message): bool
    {
        $config = config('chatbot.search', []);
        $trimmed = trim($message);

        $minLength = (int) Arr::get($config, 'min_query_length', 12);
        if (mb_strlen($trimmed) < $minLength) {
            return false;
        }

        $normalized = Str::lower($trimmed);
        $blockedTerms = Arr::get($config, 'blocked_terms', []);
        if (! empty($blockedTerms) && Str::contains($normalized, $blockedTerms)) {
            return false;
        }

        $keywords = Arr::get($config, 'trigger_keywords', []);
        if (! empty($keywords) && Str::contains($normalized, $keywords)) {
            return true;
        }

        return Str::contains($normalized, ['?', 'current', 'today', 'recent', 'latest']);
    }

    protected function performWebSearch(string $query): array
    {
        $config = config('chatbot.search', []);
        $driver = Arr::get($config, 'driver', 'serpapi');

        return match ($driver) {
            'serpapi' => $this->searchWithSerpApi($query, $config),
            default => [],
        };
    }

    protected function searchWithSerpApi(string $query, array $config): array
    {
        $settings = $config['serpapi'] ?? [];
        $apiKey = $settings['api_key'] ?? null;

        if (! $apiKey) {
            return [];
        }

        $endpoint = $settings['endpoint'] ?? 'https://serpapi.com/search';

        $params = [
            'engine' => $settings['engine'] ?? 'google',
            'q' => $query,
            'num' => (int) Arr::get($config, 'max_results', 4),
            'api_key' => $apiKey,
            'hl' => $settings['hl'] ?? 'en',
            'gl' => $settings['gl'] ?? 'us',
            'device' => $settings['device'] ?? 'desktop',
        ];

        if (! empty($settings['tbm'])) {
            $params['tbm'] = $settings['tbm'];
        }

        $params = array_filter($params, fn ($value) => $value !== null && $value !== '');

        try {
            $response = $this->http
                ->timeout((int) ($settings['timeout'] ?? 10))
                ->acceptJson()
                ->get($endpoint, $params)
                ->throw()
                ->json();
        } catch (RequestException $exception) {
            Log::warning('Chatbot web search failed', [
                'provider' => 'serpapi',
                'message' => $exception->getMessage(),
            ]);

            return [];
        } catch (Throwable $exception) {
            Log::warning('Chatbot web search error', [
                'provider' => 'serpapi',
                'message' => $exception->getMessage(),
            ]);

            return [];
        }

        return $this->mapSerpApiResults($response);
    }

    protected function mapSerpApiResults(array $response): array
    {
        $prioritisedBatches = [
            Arr::get($response, 'news_results', []),
            Arr::get($response, 'top_stories', []),
            Arr::get($response, 'organic_results', []),
        ];

        return collect($prioritisedBatches)
            ->flatten(1)
            ->flatMap(function ($item) {
                if (isset($item['news_articles']) && is_array($item['news_articles'])) {
                    return $item['news_articles'];
                }

                if (isset($item['articles']) && is_array($item['articles'])) {
                    return $item['articles'];
                }

                return [$item];
            })
            ->map(fn ($item) => $this->formatSerpApiResult($item))
            ->filter()
            ->values()
            ->all();
    }

    protected function formatSerpApiResult(array $item): ?array
    {
        $title = $item['title'] ?? $item['news_title'] ?? null;
        $url = $item['link'] ?? $item['news_url'] ?? $item['url'] ?? null;

        if (! $title || ! $url) {
            return null;
        }

        $snippetCandidates = [
            $item['snippet'] ?? null,
            Arr::get($item, 'snippet_highlighted_words.0'),
            $item['summary'] ?? null,
            Arr::get($item, 'content'),
            Arr::get($item, 'source'),
        ];

        $snippet = collect($snippetCandidates)
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => trim(preg_replace('/\s+/', ' ', (string) $value)))
            ->first() ?: 'No summary available.';

        $published = $item['date'] ?? $item['published'] ?? null;
        if ($published) {
            $snippet = trim($snippet . ' (Published: ' . $published . ')');
        }

        return [
            'title' => Str::limit(trim((string) $title), 160),
            'snippet' => Str::limit($snippet, 220),
            'url' => $url,
        ];
    }
}
