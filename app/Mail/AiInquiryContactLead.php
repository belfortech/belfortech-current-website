<?php

namespace App\Mail;

use App\Models\AiInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AiInquiryContactLead extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ?AiInquiry $inquiry,
        public array $contact
    ) {
    }

    public function build(): self
    {
        return $this->subject('New chatbot lead contact details')
            ->markdown('mail.ai_inquiry_contact_lead');
    }
}

