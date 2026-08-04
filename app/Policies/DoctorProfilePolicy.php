<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\DoctorProfile;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

/**
 * اطلاعات پزشکان برای همه‌ی نقش‌های احرازشده قابل مشاهده است (بیمار هم باید
 * بتواند پزشک را ببیند تا نوبت بگیرد)، اما تغییر آن فقط برای مدیر مجاز است.
 */
class DoctorProfilePolicy
{
    use ChecksPermissions;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->role !== null;
    }

    public function view(User $user, DoctorProfile $profile): bool
    {
        // پزشک فقط پروفایل خودش را در پنل خودش می‌بیند.
        if ($user->isDoctor()) {
            return $profile->getKey() === $user->doctorProfileId();
        }

        return $user->role !== null;
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function update(User $user, DoctorProfile $profile): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function delete(User $user, DoctorProfile $profile): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }
}
