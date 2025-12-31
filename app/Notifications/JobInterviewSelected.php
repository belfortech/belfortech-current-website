<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobInterviewSelected extends Notification implements ShouldQueue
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
            ->subject('Interview Invitation | ' . ($job->title ?? 'Belfor Tech Consultants'))
            ->line('Great news ' . $this->application->full_name . '!')
            ->line('You have been shortlisted for an interview for the ' . ($job->title ?? 'role') . '.')
            ->line('Our talent team will reach out shortly with scheduling details. Please keep an eye on your inbox.')
            ->line('If you have any questions, reach us at info@belfortech.dev.')
            ->salutation('— Belfor Tech Consultants');
    }
}
