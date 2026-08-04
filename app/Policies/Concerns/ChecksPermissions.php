<?php

namespace App\Policies\Concerns;

use App\Enums\Permission;
use App\Models\User;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

/**
 * پل میان Policyها و دسترسی‌های اسپتی.
 *
 * اگر دسترسی هنوز seed نشده باشد (مثلاً در تست‌های ناقص) به‌جای پرتاب استثنا
 * پاسخ منفی می‌دهیم تا رفتار سیستم امن و قابل پیش‌بینی بماند.
 */
trait ChecksPermissions
{
    protected function allows(User $user, Permission $permission): bool
    {
        try {
            return $user->hasPermissionTo($permission->value, 'web');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /** مدیر همیشه اجازه دارد؛ در before() هر Policy استفاده می‌شود. */
    protected function isAdmin(User $user): bool
    {
        return $user->isAdmin();
    }
}
