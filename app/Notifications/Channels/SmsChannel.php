<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    public function send($notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toSms')) return;

        $mobile = $notifiable->routeNotificationFor('sms', $notification);
        if (! $mobile) return;

        $message = $notification->toSms($notifiable);

        try {
            Http::get('https://api.kavenegar.com/v1/' . config('services.kavenegar.key') . '/sms/send.json', [
                'receptor' => $mobile,
                'sender'   => config('services.kavenegar.sender'),
                'message'  => $message,
            ]);
        } catch (\Throwable $e) {
            Log::warning('SMS failed: ' . $e->getMessage());
        }
    }
}
