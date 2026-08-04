<?php

namespace App\Observers;

use App\Models\User;
use Spatie\Permission\Models\Role;

/**
 * ستون users.role مرجع نمایشی و ایندکس‌شده باقی می‌ماند و این Observer آن را
 * با نقش‌های اسپتی همگام نگه می‌دارد؛ بنابراین Policyها می‌توانند به
 * hasPermissionTo() تکیه کنند بدون آنکه کد موجود بشکند.
 */
class UserObserver
{
    public function created(User $user): void
    {
        $this->syncRole($user);
    }

    public function updated(User $user): void
    {
        if ($user->wasChanged('role')) {
            $this->syncRole($user);
        }
    }

    private function syncRole(User $user): void
    {
        if ($user->role === null) {
            return;
        }

        // اگر seeder نقش‌ها هنوز اجرا نشده باشد، نقش را همان‌جا می‌سازیم.
        Role::findOrCreate($user->role->value, 'web');

        $user->syncRoles([$user->role->value]);
    }
}
