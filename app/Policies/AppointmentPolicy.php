<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Appointment;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class AppointmentPolicy
{
    use ChecksPermissions;

    /** مدیر به همه‌ی نوبت‌ها دسترسی کامل دارد. */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, Permission::AppointmentsView);
    }

    public function view(User $user, Appointment $a): bool
    {
        if (! $this->allows($user, Permission::AppointmentsView)) {
            return false;
        }

        return $this->owns($user, $a);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::AppointmentsCreate);
    }

    public function update(User $user, Appointment $a): bool
    {
        if (! $this->allows($user, Permission::AppointmentsUpdate)) {
            return false;
        }

        return $this->owns($user, $a);
    }

    public function delete(User $user, Appointment $a): bool
    {
        return $this->allows($user, Permission::AppointmentsDelete) && $this->owns($user, $a);
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user, Permission::AppointmentsDelete);
    }

    public function restore(User $user, Appointment $a): bool
    {
        return $this->delete($user, $a);
    }

    public function forceDelete(User $user, Appointment $a): bool
    {
        return $this->delete($user, $a);
    }

    /**
     * لغو نوبت: کارکنان با دسترسی ویرایش، و بیمار فقط روی نوبت خودش و
     * در چارچوب قاعده‌ی زمانی isCancellableByPatient().
     */
    public function cancel(User $user, Appointment $a): bool
    {
        if ($user->isPatient()) {
            return $a->patient_profile_id === $user->patientProfileId()
                && $a->isCancellableByPatient();
        }

        return $this->allows($user, Permission::AppointmentsUpdate) && $this->owns($user, $a);
    }

    public function reschedule(User $user, Appointment $a): bool
    {
        return $this->cancel($user, $a);
    }

    /**
     * محدودسازی سطر: پزشک فقط نوبت‌های خودش، بیمار فقط نوبت‌های خودش.
     * منشی و پرستار به همه‌ی نوبت‌های کلینیک نیاز دارند.
     */
    private function owns(User $user, Appointment $a): bool
    {
        return match (true) {
            $user->isDoctor() => $a->doctor_profile_id === $user->doctorProfileId(),
            $user->isPatient() => $a->patient_profile_id === $user->patientProfileId(),
            default => $user->isStaff(),
        };
    }
}
