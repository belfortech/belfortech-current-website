<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobApplicationSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly JobApplication $application)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->application->job;

        return (new MailMessage())
            ->subject('Application Received | ' . ($job->title ?? 'Belfor Tech Consultants'))
            ->line('Hi ' . $this->application->full_name . ',')
            ->line('Thanks for applying for the ' . ($job->title ?? 'role') . ' at Belfor Tech Consultants.')
            ->line('Our team is reviewing your profile and we will keep you posted on next steps.')
            ->action('View our work', route('portfolio'))
            ->line('If you have any questions, reply to this email or contact info@belfortech.dev.');
    }
}
