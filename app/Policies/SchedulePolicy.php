<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Schedule;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

/**
 * برنامه‌ی هفتگی پزشکان برای همه‌ی کارکنان قابل مشاهده است (منشی برای
 * نوبت‌دهی به آن نیاز دارد) اما تغییر آن فقط از پنل مدیر انجام می‌شود.
 */
class SchedulePolicy
{
    use ChecksPermissions;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Schedule $schedule): bool
    {
        return $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::SettingsManage);
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $this->allows($user, Permission::SettingsManage);
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        return $this->allows($user, Permission::SettingsManage);
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user, Permission::SettingsManage);
    }
}
