<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(): View
    {
        $details = config('contact.details', []);

        return view('contact', [
            'contactDetails' => [
                'address' => $details['address'] ?? '993 Renner Burg, West Rond, MT 94251-030',
                'emails' => $details['emails'] ?? [],
                'phones' => $details['phones'] ?? [],
                'hours' => $details['hours'] ?? null,
            ],
            'serviceOptions' => config('contact.service_options', []),
            'mapEmbedUrl' => $details['map_embed_url'] ?? null,
        ]);
    }

    public function submit(ContactFormRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $message = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'service' => $data['service'] ?? null,
            'message' => $data['message'],
            'consent' => (bool) ($data['consent'] ?? false),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $recipients = array_values(array_filter(config('contact.notification_recipients', [])));

        if (! empty($recipients)) {
            try {
                Mail::send('emails.contact.notification', ['contact' => $message], function ($mail) use ($recipients, $message) {
                    $mail->to($recipients)
                        ->replyTo($message->email, $message->name)
                        ->subject('New contact enquiry from ' . $message->name);
                });
            } catch (Throwable $exception) {
                Log::warning('Contact notification email failed', [
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('contact.show')
            ->with('status', 'Thanks for reaching out. Our team will get back to you within one business day.');
    }
}
