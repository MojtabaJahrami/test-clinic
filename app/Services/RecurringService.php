<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\RecurringPattern;
use Illuminate\Support\Facades\DB;

class RecurringService
{
    public function __construct(protected SlotService $slots) {}

    /**
     * تولید سری نوبت‌ها از روی الگو.
     *
     * @return array{created: int, skipped: array<int, string>}
     */
    public function generate(RecurringPattern $pattern, ?string $preferredTime = null): array
    {
        $sessions = $this->slots->getAvailableSlotsForRecurring(
            $pattern->doctorProfile,
            $pattern->start_date->copy(),
            $pattern->frequency->value,
            $pattern->interval,
            $pattern->occurrences,
            $preferredTime,
        );

        $created = 0;
        $skipped = [];

        DB::transaction(function () use ($pattern, $sessions, &$created, &$skipped) {
            foreach ($sessions as $session) {
                /** @var \Carbon\Carbon $date */
                $date = $session['date'];
                $slot = $session['slot'];

                $conflict = Appointment::where('doctor_profile_id', $pattern->doctor_profile_id)
                    ->whereDate('appointment_date', $date)
                    ->whereIn('status', AppointmentStatus::blocking())
                    ->where('start_time', '<', $slot->end)
                    ->where('end_time', '>', $slot->start)
                    ->exists();

                if ($conflict) {
                    $skipped[] = $date->format('Y-m-d');
                    continue;
                }

                Appointment::create([
                    'doctor_profile_id'    => $pattern->doctor_profile_id,
                    'patient_profile_id'   => $pattern->patient_profile_id,
                    'schedule_id'          => $slot->scheduleId,
                    'recurring_pattern_id' => $pattern->id,
                    'appointment_date'     => $date,
                    'start_time'           => $slot->start,
                    'end_time'             => $slot->end,
                    'status'               => AppointmentStatus::Confirmed->value,
                ]);
                $created++;
            }
        });

        return ['created' => $created, 'skipped' => $skipped];
    }
}
