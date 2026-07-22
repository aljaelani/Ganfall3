<?php

namespace App\Notifications;

use App\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WhatsAppSampleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $messageText) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return [WhatsAppChannel::class];
    }

    /**
     * Get the WhatsApp representation of the notification.
     */
    public function toWhatsApp($notifiable): string
    {
        return $this->messageText;
    }
}
