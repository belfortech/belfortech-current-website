<?php

namespace App\Support\Chatbot;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class KnowledgeBase
{
    /**
     * Build the list of knowledge entries from config files.
     *
     * @return array<int, array{title: string, body: string}>
     */
    public static function entries(): array
    {
        $entries = [];

        // Services catalog
        $services = collect(config('services.items', []));
        foreach ($services as $service) {
            $slug = $service['slug'] ?? null;
            $entries[] = [
                'title' => $service['name'] ?? 'Service',
                'body' => self::buildParagraph([
                    $service['summary'] ?? null,
                    self::listToSentence($service['highlights'] ?? [], 'label', 'description'),
                    self::listToSentence($service['deliverables'] ?? []),
                ]),
                'url' => self::urlFor('services.show', $slug ? ['slug' => $slug] : [], $slug ? 'services/' . $slug : null),
            ];
        }

        // Pricing plans
        $plans = collect(config('pricing.plans', []));
        foreach ($plans as $plan) {
            $price = $plan['price'] ?? [];
            $priceSummary = self::formatPrice($price);
            $entries[] = [
                'title' => $plan['name'] ?? 'Plan',
                'body' => self::buildParagraph([
                    $plan['summary'] ?? null,
                    $priceSummary,
                    self::listToSentence($plan['features']['items'] ?? []),
                ]),
                'url' => self::urlFor('pricing', [], 'pricing'),
            ];
        }

        // Contact information
        $contact = config('contact.details', []);
        $contactParts = [];
        if (! empty($contact['address'])) {
            $contactParts[] = 'Office address: ' . $contact['address'];
        }
        if (! empty($contact['emails'])) {
            $contactParts[] = 'Emails: ' . implode(', ', $contact['emails']);
        }
        if (! empty($contact['phones'])) {
            $contactParts[] = 'Phone numbers: ' . implode(', ', $contact['phones']);
        }
        if (! empty($contact['hours'])) {
            $contactParts[] = 'Hours: ' . $contact['hours'];
        }
        if ($contactParts) {
            $entries[] = [
                'title' => 'Contact & office',
                'body' => implode('. ', $contactParts),
                'url' => self::urlFor('contact.show', [], 'contact'),
            ];
        }

        // Chatbot FAQ data
        $faqs = collect(config('chatbot_knowledge.faqs', []));
        foreach ($faqs as $faq) {
            $entries[] = [
                'title' => $faq['question'] ?? 'FAQ',
                'body' => trim((string) ($faq['answer'] ?? '')),
                'url' => $faq['url'] ?? null,
            ];
        }

        return array_filter($entries, fn ($entry) => filled($entry['body'] ?? null));
    }

    /**
     * Find the most relevant entries for a query.
     *
     * @return array<int, array{title: string, body: string}>
     */
    public static function search(string $query, int $limit = 3): array
    {
        $query = Str::lower($query);
        if (blank($query)) {
            return [];
        }

        $entries = self::entries();
        $scored = [];
        foreach ($entries as $entry) {
            $text = Str::lower($entry['title'] . ' ' . $entry['body']);
            $score = self::score($query, $text);
            if ($score > 0) {
                $scored[] = $entry + ['score' => $score];
            }
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice(array_map(fn ($entry) => Arr::except($entry, ['score']), $scored), 0, $limit);
    }

    /**
     * Format search results into a compact context string.
     */
    public static function buildContext(string $query, int $limit = 3): ?string
    {
        $matches = self::search($query, $limit);
        if (empty($matches)) {
            return null;
        }

        $lines = [];
        foreach ($matches as $match) {
            $source = $match['url'] ?? null;
            $lines[] = trim(
                $match['title']
                . ($source ? ' (Source: ' . $source . ')' : '')
                . ":\n"
                . $match['body']
            );
        }

        return implode("\n\n", $lines);
    }

    protected static function score(string $query, string $text): float
    {
        $score = 0;
        $queryTokens = array_filter(explode(' ', $query));

        foreach ($queryTokens as $token) {
            if (str_contains($text, $token)) {
                $score += 1;
            }
        }

        similar_text($query, $text, $similarity);
        $score += $similarity / 100;

        return $score;
    }

    protected static function buildParagraph(array $parts): string
    {
        $parts = array_filter(array_map('trim', $parts));
        return implode(' ', $parts);
    }

    protected static function listToSentence(array $items, ?string $labelKey = null, ?string $descriptionKey = null): ?string
    {
        $sentences = [];
        foreach ($items as $item) {
            if (is_array($item)) {
                $label = $labelKey ? ($item[$labelKey] ?? null) : null;
                $description = $descriptionKey ? ($item[$descriptionKey] ?? null) : null;
                $text = trim(($label ? $label . ': ' : '') . ($description ?? ''));
                if ($text) {
                    $sentences[] = $text;
                }
            } elseif (is_string($item)) {
                $sentences[] = $item;
            }
        }

        if (empty($sentences)) {
            return null;
        }

        return implode(' | ', $sentences);
    }

    protected static function formatPrice(array $price): ?string
    {
        if (($price['is_quote'] ?? false) && ($price['label'] ?? null)) {
            return $price['label'];
        }

        if (! empty($price['amount'])) {
            $currency = $price['currency'] ?? 'KES';
            return sprintf('Price: %s %s', $currency, $price['amount']);
        }

        return null;
    }

    protected static function urlFor(string $route, array $parameters = [], ?string $fallbackPath = null): ?string
    {
        try {
            if (! empty($parameters)) {
                return route($route, $parameters);
            }

            return route($route);
        } catch (\Throwable $exception) {
            if ($fallbackPath) {
                return url($fallbackPath);
            }

            return null;
        }
    }
}
