<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TriageRequest extends Notification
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
            'title'          => 'نیاز به ثبت علائم حیاتی',
            'appointment_id' => $this->appointment->id,
            'patient'        => $this->appointment->patientProfile?->user?->name ?? $this->appointment->guest_name,
            'time'           => $this->appointment->start_time,
        ];
    }
}
