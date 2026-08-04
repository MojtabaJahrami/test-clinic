<?php

namespace Database\Seeders;

use App\Enums\Permission as PermissionEnum;
use App\Enums\Role as RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * ساخت نقش‌ها و دسترسی‌های اسپتی. اجرای مکرر آن بی‌خطر است (idempotent).
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionEnum::values() as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (RoleEnum::cases() as $case) {
            Role::findOrCreate($case->value, 'web')
                ->syncPermissions(PermissionEnum::forRole($case));
        }

        $this->backfillExistingUsers();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * کاربرانی که پیش از افزودن UserObserver ساخته شده‌اند نقش اسپتی ندارند و
     * بدون این مرحله همه‌ی مجوزهایشان را از دست می‌دهند.
     */
    private function backfillExistingUsers(): void
    {
        User::query()
            ->whereNotNull('role')
            ->with('roles')
            ->chunkById(200, function ($users): void {
                foreach ($users as $user) {
                    if (! $user->hasRole($user->role->value)) {
                        $user->syncRoles([$user->role->value]);
                    }
                }
            });
    }
}
