<?php

namespace App\Notifications;

use App\Models\PromotionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PromotionApprovedNotification extends Notification
{
    use Queueable;

    public function __construct(public PromotionRequest $promotion) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Promotion Request Approved – ' . $this->promotion->employee->full_name)
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('A promotion request has been approved.')
            ->line('**Employee:** ' . $this->promotion->employee->full_name)
            ->line('**New Position:** ' . ($this->promotion->newPosition->title ?? 'N/A'))
            ->line('**Effective Date:** ' . $this->promotion->effective_date?->format('M d, Y'))
            ->action('View Promotion', route('promotion.promotions.show', $this->promotion))
            ->line('Thank you for using i360 HCM.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'         => 'promotion_approved',
            'title'        => 'Promotion Approved',
            'message'      => $this->promotion->employee->full_name . ' has been approved for promotion to ' . ($this->promotion->newPosition->title ?? 'a new position') . '.',
            'url'          => route('promotion.promotions.show', $this->promotion),
            'promotion_id' => $this->promotion->id,
        ];
    }
}
