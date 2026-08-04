<?php

use App\Models\DoctorProfile;
use App\Models\Specialty;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the `uses()` function to bind a different classes or traits.
|
*/

uses(TestCase::class, RefreshDatabase::class)->in('Feature', 'Unit');

/*
 * Policyها بر پایه‌ی مجوزهای Spatie کار می‌کنند، پس نقش‌ها و مجوزها باید در هر
 * تست موجود باشند. کش مجوزها هم پاک می‌شود تا میان تست‌ها نشتی نداشته باشیم.
 */
uses()->beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    app(PermissionRegistrar::class)->forgetCachedPermissions();
})->in('Feature', 'Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that the values
| meet certain conditions. The expectations that allow you to express
| your testing aims are called "expectations".
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function makeDoctor(): DoctorProfile
{
    $user = User::factory()->create(['role' => 'doctor']);
    $spec = Specialty::firstOrCreate(['slug' => 'general'], ['name' => 'عمومی']);

    return DoctorProfile::create([
        'user_id' => $user->id,
        'specialty_id' => $spec->id,
        'medical_license_number' => (string) rand(10000, 99999),
        'visit_fee' => 500000,
        'is_active' => true,
    ]);
}
