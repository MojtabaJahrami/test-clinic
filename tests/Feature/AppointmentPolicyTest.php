<?php

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\Specialty;
use App\Models\User;

it('patient can only view own appointments', function () {
    $doctor = makeDoctor();
    $u1 = User::factory()->create(['role' => 'patient']);
    $u2 = User::factory()->create(['role' => 'patient']);
    $p1 = PatientProfile::create(['user_id' => $u1->id]);
    $p2 = PatientProfile::create(['user_id' => $u2->id]);

    $apt = Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'patient_profile_id' => $p1->id,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00', 'end_time' => '09:15',
        'status' => 'confirmed',
    ]);

    expect($u1->can('view', $apt))->toBeTrue()
        ->and($u2->can('view', $apt))->toBeFalse();
});

it('admin can view and update any appointment', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $doctor = makeDoctor();
    $patient = User::factory()->create(['role' => 'patient']);
    $pp = PatientProfile::create(['user_id' => $patient->id]);

    $apt = Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'patient_profile_id' => $pp->id,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00', 'end_time' => '09:15',
        'status' => 'confirmed',
    ]);

    expect($admin->can('view', $apt))->toBeTrue()
        ->and($admin->can('update', $apt))->toBeTrue()
        ->and($admin->can('cancel', $apt))->toBeTrue();
});

it('doctor can only view own appointments', function () {
    $otherDoctor = makeDoctor();
    $doctorUser = User::factory()->create(['role' => 'doctor']);
    $spec = Specialty::first() ?? Specialty::create(['name' => 'تست', 'slug' => 'test']);
    $myDoctor = DoctorProfile::create([
        'user_id' => $doctorUser->id, 'specialty_id' => $spec->id,
        'medical_license_number' => '99999', 'is_active' => true,
    ]);

    $patient = User::factory()->create(['role' => 'patient']);
    $pp = PatientProfile::create(['user_id' => $patient->id]);

    $otherApt = Appointment::create([
        'doctor_profile_id' => $otherDoctor->id,
        'patient_profile_id' => $pp->id,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00', 'end_time' => '09:15',
        'status' => 'confirmed',
    ]);

    expect($doctorUser->can('view', $otherApt))->toBeFalse();
});
