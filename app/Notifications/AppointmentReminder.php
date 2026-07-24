<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Notifications\Channels\SmsChannel;
use App\Support\Jalali;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentReminder extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable): array
    {
        return ['database', SmsChannel::class];
    }

    public function toSms($notifiable): string
    {
        $d = Jalali::date($this->appointment->appointment_date);
        return "یادآوری: نوبت شما فردا {$d} ساعت {$this->appointment->start_time} می‌باشد. کلینیک سلامت";
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'یادآوری نوبت',
            'date'  => Jalali::date($this->appointment->appointment_date),
            'time'  => $this->appointment->start_time,
        ];
    }
}
