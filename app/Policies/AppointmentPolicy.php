<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role->value, ['admin', 'secretary', 'doctor', 'nurse']);
    }

    public function view(User $user, Appointment $a): bool
    {
        return match ($user->role->value) {
            'admin', 'secretary' => true,
            'doctor'  => $a->doctor_profile_id === $user->doctorProfile?->id,
            'nurse'   => true,
            'patient' => $a->patient_profile_id === $user->patientProfile?->id,
            default   => false,
        };
    }

    public function update(User $user, Appointment $a): bool
    {
        return in_array($user->role->value, ['admin', 'secretary'])
            || ($user->isDoctor() && $a->doctor_profile_id === $user->doctorProfile?->id);
    }

    public function cancel(User $user, Appointment $a): bool
    {
        if (in_array($user->role->value, ['admin', 'secretary'])) return true;

        return $user->isPatient()
            && $a->patient_profile_id === $user->patientProfile?->id
            && $a->isCancellableByPatient();
    }

    public function reschedule(User $user, Appointment $a): bool
    {
        return $this->cancel($user, $a);
    }
}
