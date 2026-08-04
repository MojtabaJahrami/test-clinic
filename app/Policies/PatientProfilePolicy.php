<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\PatientProfile;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class PatientProfilePolicy
{
    use ChecksPermissions;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, Permission::PatientsView);
    }

    public function view(User $user, PatientProfile $profile): bool
    {
        return $this->allows($user, Permission::PatientsView) && $this->owns($user, $profile);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::PatientsCreate);
    }

    public function update(User $user, PatientProfile $profile): bool
    {
        return $this->allows($user, Permission::PatientsUpdate) && $this->owns($user, $profile);
    }

    public function delete(User $user, PatientProfile $profile): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    /**
     * پزشک فقط بیمارانی را می‌بیند که با او نوبت داشته‌اند؛ بیمار فقط پرونده‌ی خودش.
     */
    private function owns(User $user, PatientProfile $profile): bool
    {
        return match (true) {
            $user->isPatient() => $profile->getKey() === $user->patientProfileId(),
            $user->isDoctor() => $profile->appointments()
                ->where('doctor_profile_id', $user->doctorProfileId())
                ->exists(),
            default => $user->isStaff(),
        };
    }
}
