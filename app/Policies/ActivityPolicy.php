<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Activitylog\Models\Activity;

/**
 * مجوز دسترسی به گزارش فعالیت‌ها (تایم‌لاین نوبت‌ها و صفحه‌ی سراسری رویدادها).
 * گزارش فقط خواندنی است؛ ایجاد/ویرایش/حذف برای هیچ‌کس مجاز نیست.
 */
class ActivityPolicy
{
    protected function isStaff(User $user): bool
    {
        return in_array($user->role->value, ['admin', 'secretary', 'doctor', 'nurse']);
    }

    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Activity $activity): bool
    {
        return $this->isStaff($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Activity $activity): bool
    {
        return false;
    }

    public function delete(User $user, Activity $activity): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function restore(User $user, Activity $activity): bool
    {
        return false;
    }

    public function restoreAny(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user, Activity $activity): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }

    public function replicate(User $user, Activity $activity): bool
    {
        return false;
    }

    public function reorder(User $user): bool
    {
        return false;
    }
}
