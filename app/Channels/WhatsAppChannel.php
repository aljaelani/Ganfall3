<?php

namespace App\Channels;

use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    public function __construct(protected WhatsAppService $whatsAppService) {}

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        $to = null;

        // Cek custom route method
        if (method_exists($notifiable, 'routeNotificationForWhatsApp')) {
            $to = $notifiable->routeNotificationForWhatsApp($notification);
        } else {
            // Default fallback ke kolom di user
            $to = $notifiable->phone ?? $notifiable->phone_number;
        }

        if (! $to) {
            return;
        }

        // Dapatkan pesan dari method toWhatsApp
        $message = '';
        if (method_exists($notification, 'toWhatsApp')) {
            $message = $notification->toWhatsApp($notifiable);
        } else {
            Log::error('Method toWhatsApp does not exist on notification class: '.get_class($notification));

            return;
        }

        $this->whatsAppService->sendMessage($to, $message);
    }
}
