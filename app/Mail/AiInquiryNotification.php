<?php

namespace App\Mail;

use App\Models\AiInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AiInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public AiInquiry $inquiry,
        public array $history = []
    ) {
    }

    public function build(): self
    {
        return $this->subject('New AI inquiry received')
            ->markdown('mail.ai_inquiry_notification');
    }
}

