<?php

namespace App\Notifications;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class InterviewScheduledNotification extends Notification
{
    use Queueable;

    public function __construct(public Interview $interview) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Interview Scheduled – ' . $this->interview->applicant->full_name)
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('An interview has been scheduled.')
            ->line('**Candidate:** ' . $this->interview->applicant->full_name)
            ->line('**Date/Time:** ' . $this->interview->scheduled_at?->format('M d, Y g:i A'))
            ->line('**Type:** ' . ucfirst($this->interview->interview_type ?? 'N/A'))
            ->action('View Interview', route('selection.interviews.show', $this->interview))
            ->line('Thank you for using i360 HCM.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'         => 'interview_scheduled',
            'title'        => 'Interview Scheduled',
            'message'      => 'Interview with ' . $this->interview->applicant->full_name . ' scheduled for ' . $this->interview->scheduled_at?->format('M d, Y g:i A') . '.',
            'url'          => route('selection.interviews.show', $this->interview),
            'interview_id' => $this->interview->id,
        ];
    }
}
