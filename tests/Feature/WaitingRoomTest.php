<?php

use App\Enums\AppointmentStatus;
use App\Livewire\WaitingRoom;
use App\Models\Appointment;
use Livewire\Livewire;

function makeAppointment(int $doctorId, string $start, string $end, string $status = 'confirmed', array $extra = []): Appointment
{
    return Appointment::create(array_merge([
        'doctor_profile_id' => $doctorId,
        'appointment_date'  => today()->format('Y-m-d'),
        'start_time'        => $start,
        'end_time'          => $end,
        'status'            => $status,
    ], $extra));
}

it('groups today queue by doctor and drops completed appointments', function () {
    $a = makeDoctor();
    $b = makeDoctor();

    makeAppointment($a->id, '09:00', '09:15', AppointmentStatus::Completed->value);
    makeAppointment($a->id, '09:15', '09:30');
    makeAppointment($b->id, '10:00', '10:15');

    $queues = Livewire::test(WaitingRoom::class)->instance()->doctorQueues();

    expect($queues)->toHaveCount(2)
        ->and($queues[$a->id]['total'])->toBe(2)
        ->and($queues[$a->id]['completed'])->toBe(1)
        ->and($queues[$a->id]['queue'])->toHaveCount(1)
        ->and($queues[$a->id]['progress'])->toBe(50)
        ->and($queues[$b->id]['queue'])->toHaveCount(1);
});

it('marks the appointment covering the current time as in-visit', function () {
    $doctor = makeDoctor();

    $current = makeAppointment($doctor->id, now()->subMinutes(5)->format('H:i'), now()->addMinutes(10)->format('H:i'));
    $next    = makeAppointment($doctor->id, now()->addMinutes(10)->format('H:i'), now()->addMinutes(25)->format('H:i'));

    $queue = Livewire::test(WaitingRoom::class)->instance()->doctorQueues()[$doctor->id];

    expect($queue['current']->id)->toBe($current->id)
        ->and($queue['next']->id)->toBe($next->id);
});

it('reports the queue position for a tracked mobile number', function () {
    $doctor = makeDoctor();

    makeAppointment($doctor->id, now()->subMinutes(5)->format('H:i'), now()->addMinutes(10)->format('H:i'));
    makeAppointment($doctor->id, now()->addMinutes(10)->format('H:i'), now()->addMinutes(25)->format('H:i'), 'confirmed', [
        'guest_name'   => 'مریم رضایی',
        'guest_mobile' => '09121112233',
    ]);

    Livewire::test(WaitingRoom::class)
        ->set('trackMobile', '09121112233')
        ->call('trackAppointment')
        ->assertHasNoErrors()
        ->assertSet('trackResult.position', 2)
        ->assertSet('trackResult.ahead', 1)
        ->assertSee('مریم رضایی');
});

it('validates the tracked mobile number', function () {
    makeDoctor();

    Livewire::test(WaitingRoom::class)
        ->set('trackMobile', '12345')
        ->call('trackAppointment')
        ->assertHasErrors('trackMobile');
});

it('reports no result when the mobile has no appointment today', function () {
    $doctor = makeDoctor();
    makeAppointment($doctor->id, '09:00', '09:15');

    Livewire::test(WaitingRoom::class)
        ->set('trackMobile', '09129998877')
        ->call('trackAppointment')
        ->assertSet('trackSearched', true)
        ->assertSet('trackResult', null);
});

it('filters the visible queues by doctor', function () {
    $a = makeDoctor();
    $b = makeDoctor();

    makeAppointment($a->id, '09:00', '09:15', 'confirmed', ['guest_name' => 'بیمار الف']);
    makeAppointment($b->id, '10:00', '10:15', 'confirmed', ['guest_name' => 'بیمار ب']);

    Livewire::test(WaitingRoom::class)
        ->assertSee('بیمار الف')
        ->assertSee('بیمار ب')
        ->set('doctorFilter', $a->id)
        ->assertSee('بیمار الف')
        ->assertDontSee('بیمار ب');
});
