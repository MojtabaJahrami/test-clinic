<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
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

function makeDoctor(): \App\Models\DoctorProfile
{
    $user = \App\Models\User::factory()->create(['role' => 'doctor']);
    $spec = \App\Models\Specialty::firstOrCreate(['slug' => 'general'], ['name' => 'عمومی']);

    return \App\Models\DoctorProfile::create([
        'user_id'                => $user->id,
        'specialty_id'           => $spec->id,
        'medical_license_number' => (string) rand(10000, 99999),
        'visit_fee'              => 500000,
        'is_active'              => true,
    ]);
}
