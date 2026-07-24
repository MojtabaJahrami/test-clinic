<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * کل دسترسی به مدیریت کاربران فقط برای مدیر کلینیک است.
     * قبل از هر بررسی دیگر، مدیر همه‌چیز را می‌تواند.
     */
    public function before(User $user): ?bool
    {
        return $user->role === Role::Admin ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, User $model): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $model): bool
    {
        return false;
    }

    public function delete(User $user, User $model): bool
    {
        return false;
    }

    /**
     * تغییر نقش فقط توسط مدیر کلینیک مجاز است.
     * (after-policy: اطمینان نهایی حتی اگر before فعال نشده باشد)
     */
    public function changeRole(User $user, User $model): bool
    {
        return $user->role === Role::Admin;
    }
}
