<?php

namespace App\Observers;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentBooked;
use App\Notifications\ReviewRequest;
use App\Notifications\TriageRequest;
use App\Services\WaitingListService;

class AppointmentObserver
{
    public function __construct(protected WaitingListService $waitingList) {}

    public function created(Appointment $appointment): void
    {
        $this->notifyPatient($appointment, new AppointmentBooked($appointment));
    }

    public function updated(Appointment $appointment): void
    {
        if (! $appointment->wasChanged('status')) {
            return;
        }

        match ($appointment->status) {
            AppointmentStatus::Confirmed => $this->onConfirmed($appointment),
            AppointmentStatus::Completed => $this->onCompleted($appointment),
            AppointmentStatus::Cancelled => $this->onCancelled($appointment),
            default => null,
        };
    }

    protected function onConfirmed(Appointment $a): void
    {
        if ($a->appointment_date->isToday()) {
            User::where('role', 'nurse')->where('is_active', true)->get()
                ->each->notify(new TriageRequest($a));
        }
    }

    protected function onCompleted(Appointment $a): void
    {
        $this->notifyPatient($a, new ReviewRequest($a));
    }

    protected function onCancelled(Appointment $a): void
    {
        $this->waitingList->notifyFirstInLine($a->doctor_profile_id, $a->appointment_date);
    }

    protected function notifyPatient(Appointment $a, $notification): void
    {
        $user = $a->patientProfile?->user;
        if ($user) {
            $user->notify($notification);
        }
    }
}
