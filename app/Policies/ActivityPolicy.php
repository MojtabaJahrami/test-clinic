<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;
use Spatie\Activitylog\Models\Activity;

/**
 * مجوز دسترسی به گزارش فعالیت‌ها (تایم‌لاین نوبت‌ها و صفحه‌ی سراسری رویدادها).
 * گزارش فقط خواندنی است؛ ایجاد/ویرایش/حذف برای هیچ‌کس مجاز نیست.
 */
class ActivityPolicy
{
    use ChecksPermissions;

    protected function canRead(User $user): bool
    {
        return $this->allows($user, Permission::ReportsView);
    }

    public function viewAny(User $user): bool
    {
        return $this->canRead($user);
    }

    public function view(User $user, Activity $activity): bool
    {
        return $this->canRead($user);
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
