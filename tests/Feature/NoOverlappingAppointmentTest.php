<?php

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Rules\NoOverlappingAppointment;
use Illuminate\Support\Facades\Validator;

it('fails when slot overlaps existing appointment', function () {
    $doctor = makeDoctor();
    Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'appointment_date' => '2025-01-10',
        'start_time' => '10:00', 'end_time' => '10:15',
        'status' => AppointmentStatus::Confirmed->value,
    ]);

    $rule = new NoOverlappingAppointment($doctor->id, '2025-01-10', '10:00', '10:15');
    $v = Validator::make(['slot' => 'x'], ['slot' => [$rule]]);

    expect($v->fails())->toBeTrue();
});

it('passes for non-overlapping slot', function () {
    $doctor = makeDoctor();
    Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'appointment_date' => '2025-01-10',
        'start_time' => '10:00', 'end_time' => '10:15',
        'status' => AppointmentStatus::Confirmed->value,
    ]);

    $rule = new NoOverlappingAppointment($doctor->id, '2025-01-10', '10:15', '10:30');
    $v = Validator::make(['slot' => 'x'], ['slot' => [$rule]]);

    expect($v->fails())->toBeFalse();
});
