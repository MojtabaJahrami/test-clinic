<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Notifications\Channels\SmsChannel;
use App\Support\Jalali;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentBooked extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable): array
    {
        return ['database', 'mail', SmsChannel::class];
    }

    public function toSms($notifiable): string
    {
        $d = Jalali::date($this->appointment->appointment_date);
        return "بیمار گرامی، نوبت شما برای {$d} ساعت {$this->appointment->start_time} ثبت شد. کلینیک سلامت";
    }

    public function toMail($notifiable): MailMessage
    {
        $d = Jalali::date($this->appointment->appointment_date);
        return (new MailMessage)
            ->subject('تأیید ثبت نوبت')
            ->greeting('سلام')
            ->line("نوبت شما برای تاریخ {$d} ساعت {$this->appointment->start_time} ثبت شد.")
            ->line('با تشکر، کلینیک سلامت');
    }

    public function toArray($notifiable): array
    {
        return [
            'title'   => 'نوبت جدید ثبت شد',
            'date'    => Jalali::date($this->appointment->appointment_date),
            'time'    => $this->appointment->start_time,
            'doctor'  => $this->appointment->doctorProfile->user->name,
        ];
    }
}
