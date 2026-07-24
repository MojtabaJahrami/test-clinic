<?php

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Rules\MinTimeBeforeCancel;

it('blocks cancellation within 24 hours', function () {
    $doctor = makeDoctor();
    $apt = Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'appointment_date' => now()->addHours(10)->format('Y-m-d'),
        'start_time' => now()->addHours(10)->format('H:i'),
        'end_time' => now()->addHours(10)->addMinutes(15)->format('H:i'),
        'status' => AppointmentStatus::Confirmed->value,
    ]);

    $failed = false;
    (new MinTimeBeforeCancel($apt))->validate('x', null, function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

it('allows cancellation beyond 24 hours', function () {
    $doctor = makeDoctor();
    $apt = Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'appointment_date' => now()->addDays(2)->format('Y-m-d'),
        'start_time' => '09:00',
        'end_time' => '09:15',
        'status' => AppointmentStatus::Confirmed->value,
    ]);

    $failed = false;
    (new MinTimeBeforeCancel($apt))->validate('x', null, function () use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});
