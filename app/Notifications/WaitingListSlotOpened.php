<?php

namespace App\Notifications;

use App\Models\WaitingList;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WaitingListSlotOpened extends Notification
{
    use Queueable;

    public function __construct(public WaitingList $entry) {}

    public function via($notifiable): array
    {
        return ['database', SmsChannel::class];
    }

    public function toSms($notifiable): string
    {
        return 'بیمار گرامی، یک ظرفیت خالی مطابق لیست انتظار شما ایجاد شد. برای رزرو اقدام کنید. کلینیک سلامت';
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'ظرفیت جدید در لیست انتظار',
            'date'  => optional($this->entry->preferred_date)->format('Y-m-d'),
        ];
    }
}
