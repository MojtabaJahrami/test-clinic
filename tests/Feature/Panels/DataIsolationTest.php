<?php

use App\Enums\DocumentType;
use App\Filament\Doctor\Resources\Appointments\AppointmentResource as DoctorAppointments;
use App\Filament\Doctor\Resources\Patients\PatientResource as DoctorPatients;
use App\Filament\Nurse\Resources\Appointments\AppointmentResource as NurseAppointments;
use App\Filament\Patient\Resources\Appointments\AppointmentResource as PatientAppointments;
use App\Filament\Patient\Resources\Prescriptions\PrescriptionResource as PatientPrescriptions;
use App\Models\Appointment;
use App\Models\MedicalDocument;
use App\Models\PatientProfile;
use App\Models\User;

function makePanelPatientProfile(): PatientProfile
{
    return PatientProfile::create([
        'user_id' => User::factory()->create(['role' => 'patient'])->id,
    ]);
}

function makePanelAppointment(int $doctorProfileId, int $patientProfileId, string $status = 'confirmed'): Appointment
{
    return Appointment::create([
        'doctor_profile_id' => $doctorProfileId,
        'patient_profile_id' => $patientProfileId,
        'appointment_date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00',
        'end_time' => '09:15',
        'status' => $status,
    ]);
}

it('scopes the doctor appointment list to the signed-in doctor', function () {
    $mine = makeDoctor();
    $other = makeDoctor();
    $patient = makePanelPatientProfile();

    $myAppointment = makePanelAppointment($mine->id, $patient->id);
    $otherAppointment = makePanelAppointment($other->id, $patient->id);

    $this->actingAs($mine->user);

    $ids = DoctorAppointments::getEloquentQuery()->pluck('id');

    expect($ids)->toContain($myAppointment->id)
        ->and($ids)->not->toContain($otherAppointment->id);
});

it('scopes the doctor patient list to patients who booked with that doctor', function () {
    $mine = makeDoctor();
    $other = makeDoctor();

    $myPatient = makePanelPatientProfile();
    $otherPatient = makePanelPatientProfile();

    makePanelAppointment($mine->id, $myPatient->id);
    makePanelAppointment($other->id, $otherPatient->id);

    $this->actingAs($mine->user);

    $ids = DoctorPatients::getEloquentQuery()->pluck('id');

    expect($ids)->toContain($myPatient->id)
        ->and($ids)->not->toContain($otherPatient->id);
});

it('scopes the patient appointment list to the signed-in patient', function () {
    $doctor = makeDoctor();
    $mine = makePanelPatientProfile();
    $other = makePanelPatientProfile();

    $myAppointment = makePanelAppointment($doctor->id, $mine->id);
    $otherAppointment = makePanelAppointment($doctor->id, $other->id);

    $this->actingAs($mine->user);

    $ids = PatientAppointments::getEloquentQuery()->pluck('id');

    expect($ids)->toContain($myAppointment->id)
        ->and($ids)->not->toContain($otherAppointment->id);
});

it('hides other patients prescriptions from the patient portal', function () {
    $mine = makePanelPatientProfile();
    $other = makePanelPatientProfile();

    $mineDoc = MedicalDocument::create([
        'documentable_type' => PatientProfile::class,
        'documentable_id' => $mine->id,
        'title' => 'نسخه من',
        'type' => DocumentType::Prescription->value,
    ]);

    $otherDoc = MedicalDocument::create([
        'documentable_type' => PatientProfile::class,
        'documentable_id' => $other->id,
        'title' => 'نسخه دیگری',
        'type' => DocumentType::Prescription->value,
    ]);

    $this->actingAs($mine->user);

    $ids = PatientPrescriptions::getEloquentQuery()->pluck('id');

    expect($ids)->toContain($mineDoc->id)
        ->and($ids)->not->toContain($otherDoc->id);

    // لایه‌ی دوم: Policy هم باید سند بیمار دیگر را رد کند.
    expect($mine->user->can('view', $otherDoc))->toBeFalse()
        ->and($mine->user->can('view', $mineDoc))->toBeTrue();
});

it('never lets a nurse delete an appointment', function () {
    $doctor = makeDoctor();
    $patient = makePanelPatientProfile();
    $appointment = makePanelAppointment($doctor->id, $patient->id);

    $nurse = User::factory()->create(['role' => 'nurse']);

    expect($nurse->can('delete', $appointment))->toBeFalse()
        ->and(NurseAppointments::canDelete($appointment))->toBeFalse()
        ->and(NurseAppointments::canCreate())->toBeFalse();
});

it('lets a secretary manage appointments but not delete them or manage users', function () {
    $doctor = makeDoctor();
    $patient = makePanelPatientProfile();
    $appointment = makePanelAppointment($doctor->id, $patient->id);

    $secretary = User::factory()->create(['role' => 'secretary']);

    expect($secretary->can('create', Appointment::class))->toBeTrue()
        ->and($secretary->can('update', $appointment))->toBeTrue()
        ->and($secretary->can('delete', $appointment))->toBeFalse()
        ->and($secretary->can('viewAny', User::class))->toBeFalse();
});
