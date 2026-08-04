<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use ChecksPermissions;
    use HandlesAuthorization;

    /**
     * مدیریت کاربران با دسترسی users.manage کنترل می‌شود که تنها به نقش مدیر
     * داده شده است. قبل از هر بررسی دیگر، مدیر همه‌چیز را می‌تواند.
     */
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function view(User $user, User $model): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function update(User $user, User $model): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    public function delete(User $user, User $model): bool
    {
        // کاربر نمی‌تواند حساب خودش را حذف کند.
        return $this->allows($user, Permission::UsersManage)
            && $user->getKey() !== $model->getKey();
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }

    /**
     * تغییر نقش فقط توسط دارنده‌ی users.manage (یعنی مدیر) مجاز است.
     * (after-policy: اطمینان نهایی حتی اگر before فعال نشده باشد)
     */
    public function changeRole(User $user, User $model): bool
    {
        return $this->allows($user, Permission::UsersManage);
    }
}
