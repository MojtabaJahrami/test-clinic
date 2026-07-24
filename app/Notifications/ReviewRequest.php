<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Support\Jalali;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReviewRequest extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title'         => 'لطفاً به ویزیت خود امتیاز دهید',
            'appointment_id'=> $this->appointment->id,
            'doctor'        => $this->appointment->doctorProfile->user->name,
            'date'          => Jalali::date($this->appointment->appointment_date),
        ];
    }
}
