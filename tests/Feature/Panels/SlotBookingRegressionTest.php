<?php

use App\Enums\AppointmentStatus;
use App\Filament\Patient\Resources\Appointments\Pages\CreateAppointment;
use App\Models\Appointment;
use App\Models\PatientProfile;
use App\Models\Schedule;
use App\Models\User;
use App\Services\SlotService;
use Carbon\Carbon;
use Livewire\Livewire;

/**
 * رگرسیون موتور اسلات پس از انتقال آن به Trait مشترک: رزرو از پرتال بیمار باید
 * start_time / end_time / schedule_id درست تولید کند و بیمار و وضعیت را
 * سمت سرور تعیین کند.
 */
it('books a slot from the patient portal with valid times and schedule', function () {
    $doctor = makeDoctor();
    $date = Carbon::tomorrow();

    $schedule = Schedule::create([
        'doctor_profile_id' => $doctor->id,
        'day_of_week' => SlotService::dayOfWeek($date),
        'start_time' => '09:00',
        'end_time' => '10:00',
        'slot_duration' => 15,
        'is_active' => true,
    ]);

    $patientUser = User::factory()->create(['role' => 'patient']);
    $patient = PatientProfile::create(['user_id' => $patientUser->id]);

    $slot = app(SlotService::class)->getAvailableSlots($doctor, $date)->first();

    expect($slot)->not->toBeNull();

    Livewire::actingAs($patientUser)
        ->test(CreateAppointment::class)
        ->fillForm([
            'doctor_profile_id' => $doctor->id,
            'appointment_date' => $date->format('Y-m-d'),
            'slot' => "{$slot->start}|{$slot->end}|{$slot->scheduleId}",
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $appointment = Appointment::latest('id')->first();

    expect($appointment)->not->toBeNull()
        ->and($appointment->doctor_profile_id)->toBe($doctor->id)
        // بیمار و وضعیت از فرم خوانده نمی‌شوند.
        ->and($appointment->patient_profile_id)->toBe($patient->id)
        ->and($appointment->status)->toBe(AppointmentStatus::Pending)
        ->and($appointment->schedule_id)->toBe($schedule->id)
        ->and(substr((string) $appointment->start_time, 0, 5))->toBe($slot->start)
        ->and(substr((string) $appointment->end_time, 0, 5))->toBe($slot->end);
});
