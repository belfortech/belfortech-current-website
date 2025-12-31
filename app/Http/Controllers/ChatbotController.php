<?php

namespace App\Http\Controllers;

use App\Mail\AiInquiryContactLead;
use App\Mail\AiInquiryNotification;
use App\Models\AiInquiry;
use App\Services\Chatbot\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function respond(Request $request, ChatbotService $chatbot): JsonResponse
    {
        abort_unless(config('chatbot.enabled'), 404);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['array'],
            'history.*.role' => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1200'],
        ]);

        $history = $data['history'] ?? [];

        $reply = $chatbot->respond(
            $data['message'],
            $history
        );

        $normalizedQuestion = Str::of($data['message'])->lower()->squish();
        $inquiry = AiInquiry::create([
            'hash' => hash('sha256', $normalizedQuestion),
            'question' => $data['message'],
            'answer' => $reply,
            'source' => 'chatbot',
            'meta' => [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'history' => $history,
            ],
        ]);

        $notificationHistory = array_merge($history, [
            ['role' => 'user', 'content' => $data['message']],
            ['role' => 'assistant', 'content' => $reply],
        ]);

        $notificationEmail = config('chatbot.notification_email');
        if ($notificationEmail) {
            Mail::to($notificationEmail)->send(new AiInquiryNotification($inquiry, $notificationHistory));
        }

        return response()->json([
            'message' => $reply,
            'inquiry_id' => $inquiry->id,
        ]);
    }

    public function storeContact(Request $request): JsonResponse
    {
        abort_unless(config('chatbot.enabled'), 404);

        $data = $request->validate([
            'inquiry_id' => ['nullable', 'integer', 'exists:ai_inquiries,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $inquiry = null;
        if (! empty($data['inquiry_id'])) {
            $inquiry = AiInquiry::find($data['inquiry_id']);
        }

        if ($inquiry) {
            $meta = $inquiry->meta ?? [];
            $meta['contact'] = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ];
            $inquiry->update(['meta' => $meta]);
        }

        $notificationEmail = config('chatbot.notification_email');
        if ($notificationEmail) {
            Mail::to($notificationEmail)->send(new AiInquiryContactLead(
                $inquiry,
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                ]
            ));
        }

        return response()->json(['status' => 'ok']);
    }
}
