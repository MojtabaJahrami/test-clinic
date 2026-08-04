<?php

use App\Models\User;
use Filament\Facades\Filament;
use Filament\Panel;

/**
 * دسترسی به پنل‌ها: هر نقش فقط پنل خودش را می‌بیند و مدیر برای پشتیبانی به
 * پنل‌های کارکنان دسترسی دارد (اما به پرتال بیمار نه).
 */
function panel(string $id): Panel
{
    return Filament::getPanel($id);
}

it('allows each role only into its own panel', function () {
    $users = collect(['admin', 'secretary', 'nurse', 'doctor', 'patient'])
        ->mapWithKeys(fn (string $role) => [$role => User::factory()->create(['role' => $role])]);

    $expected = [
        // پنل      => نقش‌های مجاز
        'admin' => ['admin'],
        'secretary' => ['admin', 'secretary'],
        'nurse' => ['admin', 'nurse'],
        'doctor' => ['admin', 'doctor'],
        'patient' => ['patient'],
    ];

    foreach ($expected as $panelId => $allowedRoles) {
        foreach ($users as $role => $user) {
            expect($user->canAccessPanel(panel($panelId)))
                ->toBe(in_array($role, $allowedRoles, true), "نقش {$role} در پنل {$panelId}");
        }
    }
});

it('denies panel access to deactivated users', function () {
    $user = User::factory()->create(['role' => 'secretary', 'is_active' => false]);

    expect($user->canAccessPanel(panel('secretary')))->toBeFalse();
});

it('sends every role to its own home panel path', function () {
    expect(User::factory()->create(['role' => 'admin'])->homePanelPath())->toBe('/admin')
        ->and(User::factory()->create(['role' => 'secretary'])->homePanelPath())->toBe('/secretary')
        ->and(User::factory()->create(['role' => 'nurse'])->homePanelPath())->toBe('/nurse')
        ->and(User::factory()->create(['role' => 'doctor'])->homePanelPath())->toBe('/doctor')
        ->and(User::factory()->create(['role' => 'patient'])->homePanelPath())->toBe('/patient');
});

it('mirrors the role column into spatie roles and permissions', function () {
    $secretary = User::factory()->create(['role' => 'secretary']);

    expect($secretary->hasRole('secretary'))->toBeTrue()
        ->and($secretary->hasPermissionTo('appointments.create'))->toBeTrue()
        // منشی نباید اجازه‌ی حذف نوبت یا مدیریت کاربران داشته باشد.
        ->and($secretary->hasPermissionTo('appointments.delete'))->toBeFalse()
        ->and($secretary->hasPermissionTo('users.manage'))->toBeFalse();

    $secretary->update(['role' => 'nurse']);

    expect($secretary->fresh()->hasRole('nurse'))->toBeTrue()
        ->and($secretary->fresh()->hasRole('secretary'))->toBeFalse()
        ->and($secretary->fresh()->hasPermissionTo('vital_signs.manage'))->toBeTrue();
});
