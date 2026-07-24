<?php

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use App\Services\SlotService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = new SlotService();
});

it('generates correct number of slots for a shift', function () {
    $doctor = makeDoctor();
    $date = Carbon::tomorrow();

    Schedule::create([
        'doctor_profile_id' => $doctor->id,
        'day_of_week' => SlotService::dayOfWeek($date),
        'start_time' => '09:00', 'end_time' => '10:00',
        'slot_duration' => 15, 'is_active' => true,
    ]);

    $slots = $this->service->getAvailableSlots($doctor, $date);

    expect($slots)->toHaveCount(4); // 09:00, 09:15, 09:30, 09:45
});

it('excludes busy slots (overlap prevention)', function () {
    $doctor = makeDoctor();
    $date = Carbon::tomorrow();

    Schedule::create([
        'doctor_profile_id' => $doctor->id,
        'day_of_week' => SlotService::dayOfWeek($date),
        'start_time' => '09:00', 'end_time' => '10:00',
        'slot_duration' => 15, 'is_active' => true,
    ]);

    Appointment::create([
        'doctor_profile_id' => $doctor->id,
        'appointment_date' => $date->format('Y-m-d'),
        'start_time' => '09:15', 'end_time' => '09:30',
        'status' => AppointmentStatus::Confirmed->value,
    ]);

    $slots = $this->service->getAvailableSlots($doctor, $date);

    expect($slots)->toHaveCount(3)
        ->and($slots->pluck('start')->toArray())->not->toContain('09:15');
});

it('returns empty for holiday override', function () {
    $doctor = makeDoctor();
    $date = Carbon::tomorrow();

    Schedule::create([
        'doctor_profile_id' => $doctor->id,
        'day_of_week' => SlotService::dayOfWeek($date),
        'start_time' => '09:00', 'end_time' => '10:00',
        'slot_duration' => 15, 'is_active' => true,
    ]);
    $doctor->scheduleOverrides()->create([
        'date' => $date->format('Y-m-d'), 'is_available' => false, 'reason' => 'تعطیل',
    ]);

    expect($this->service->getAvailableSlots($doctor, $date))->toBeEmpty();
});
