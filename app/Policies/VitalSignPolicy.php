<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Models\VitalSign;
use App\Policies\Concerns\ChecksPermissions;

class VitalSignPolicy
{
    use ChecksPermissions;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, Permission::VitalSignsManage);
    }

    public function view(User $user, VitalSign $vitalSign): bool
    {
        if ($user->isPatient()) {
            return $vitalSign->appointment?->patient_profile_id === $user->patientProfileId();
        }

        return $this->allows($user, Permission::VitalSignsManage) && $this->owns($user, $vitalSign);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::VitalSignsManage);
    }

    public function update(User $user, VitalSign $vitalSign): bool
    {
        return $this->allows($user, Permission::VitalSignsManage) && $this->owns($user, $vitalSign);
    }

    public function delete(User $user, VitalSign $vitalSign): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    private function owns(User $user, VitalSign $vitalSign): bool
    {
        if ($user->isDoctor()) {
            return $vitalSign->appointment?->doctor_profile_id === $user->doctorProfileId();
        }

        return $user->isStaff();
    }
}
