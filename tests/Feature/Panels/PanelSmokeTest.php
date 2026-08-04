<?php

use App\Models\PatientProfile;
use App\Models\User;

/**
 * دود-تست HTTP: هر پنل برای نقش خودش رندر می‌شود و برای نقش‌های دیگر ۴۰۳
 * می‌دهد. رندر شدن داشبورد یعنی ویجت‌های همان پنل هم بارگذاری شده‌اند.
 */
it('renders each dashboard for its own role', function () {
    $doctor = makeDoctor();
    $patientUser = User::factory()->create(['role' => 'patient']);
    PatientProfile::create(['user_id' => $patientUser->id]);

    $cases = [
        '/admin' => User::factory()->create(['role' => 'admin']),
        '/secretary' => User::factory()->create(['role' => 'secretary']),
        '/nurse' => User::factory()->create(['role' => 'nurse']),
        '/doctor' => $doctor->user,
        '/patient' => $patientUser,
    ];

    foreach ($cases as $path => $user) {
        $this->actingAs($user)->get($path)->assertOk();
    }
});

it('returns 403 when a role opens someone else panel', function () {
    $secretary = User::factory()->create(['role' => 'secretary']);
    $nurse = User::factory()->create(['role' => 'nurse']);

    $patientUser = User::factory()->create(['role' => 'patient']);
    PatientProfile::create(['user_id' => $patientUser->id]);

    $this->actingAs($secretary)->get('/admin')->assertForbidden();
    $this->actingAs($secretary)->get('/nurse')->assertForbidden();
    $this->actingAs($nurse)->get('/secretary')->assertForbidden();
    $this->actingAs($patientUser)->get('/admin')->assertForbidden();
    $this->actingAs($patientUser)->get('/doctor')->assertForbidden();
    // پنل بیمار حتی برای کارکنان باز نیست.
    $this->actingAs($secretary)->get('/patient')->assertForbidden();
});

it('renders the panel resource lists each role is allowed to see', function () {
    $doctor = makeDoctor();
    $patientUser = User::factory()->create(['role' => 'patient']);
    PatientProfile::create(['user_id' => $patientUser->id]);

    $secretary = User::factory()->create(['role' => 'secretary']);
    $nurse = User::factory()->create(['role' => 'nurse']);

    $this->actingAs($secretary)->get('/secretary/appointments')->assertOk();
    $this->actingAs($secretary)->get('/secretary/patients')->assertOk();
    $this->actingAs($secretary)->get('/secretary/doctor-schedules')->assertOk();

    $this->actingAs($nurse)->get('/nurse/vital-signs')->assertOk();
    $this->actingAs($nurse)->get('/nurse/patients')->assertOk();
    $this->actingAs($nurse)->get('/nurse/appointments')->assertOk();

    $this->actingAs($doctor->user)->get('/doctor/appointments')->assertOk();
    $this->actingAs($doctor->user)->get('/doctor/patients')->assertOk();
    $this->actingAs($doctor->user)->get('/doctor/prescriptions')->assertOk();

    $this->actingAs($patientUser)->get('/patient/appointments')->assertOk();
    $this->actingAs($patientUser)->get('/patient/prescriptions')->assertOk();
    $this->actingAs($patientUser)->get('/patient/medical-records')->assertOk();

    // فرم‌های ساخت نوبت (موتور اسلات) هم باید رندر شوند.
    $this->actingAs($secretary)->get('/secretary/appointments/create')->assertOk();
    $this->actingAs($patientUser)->get('/patient/appointments/create')->assertOk();
});
