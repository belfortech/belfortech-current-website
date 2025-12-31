<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'consent' => ['accepted'],
        ]);

        // TODO: Integrate with actual ESP (e.g., Mailchimp, Brevo) via API.
        $recipient = config('mail.from.address', 'info@belfortech.dev');

        Mail::raw(
            "New newsletter subscriber: {$data['email']}",
            static function ($message) use ($recipient) {
                $message->to($recipient)
                    ->subject('New Newsletter Subscriber');
            }
        );

        return back()->with('status', 'Thanks for subscribing! Please check your inbox for confirmation.');
    }
}
