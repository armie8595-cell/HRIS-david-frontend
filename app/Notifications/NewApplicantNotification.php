<?php

namespace App\Notifications;

use App\Models\Applicant;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewApplicantNotification extends Notification
{
    use Queueable;

    public function __construct(public Applicant $applicant) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Applicant: ' . $this->applicant->full_name)
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('A new applicant has applied for **' . $this->applicant->jobPosting->title . '**.')
            ->line('**Name:** ' . $this->applicant->full_name)
            ->line('**Email:** ' . $this->applicant->email)
            ->action('Review Applicant', route('recruitment.applicants.show', $this->applicant))
            ->line('Thank you for using i360 HCM.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'          => 'new_applicant',
            'title'         => 'New Applicant Received',
            'message'       => $this->applicant->full_name . ' applied for ' . ($this->applicant->jobPosting->title ?? 'a position') . '.',
            'url'           => route('recruitment.applicants.show', $this->applicant),
            'applicant_id'  => $this->applicant->id,
        ];
    }
}
