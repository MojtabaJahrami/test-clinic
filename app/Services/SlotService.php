<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\DoctorProfile;
use App\Models\Schedule;
use App\Models\ScheduleOverride;
use App\Support\Slot;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class SlotService
{
    /**
     * تبدیل شماره‌ی روز Carbon (0=یکشنبه..6=شنبه) به کانونشن داخلی (0=شنبه..6=جمعه).
     */
    public static function dayOfWeek(Carbon $date): int
    {
        // Carbon: 0=Sunday..6=Saturday  →  داخلی: 0=Saturday..6=Friday
        return (int) $date->dayOfWeek === 6 ? 0 : (int) $date->dayOfWeek + 1;
    }

    /**
     * فهرست اسلات‌های خالی یک پزشک در یک روز مشخص.
     *
     * @return Collection<int, Slot>
     */
    public function getAvailableSlots(DoctorProfile $doctor, Carbon $date): Collection
    {
        $date = $date->copy()->startOfDay();

        if ($date->isBefore(today())) {
            return collect();
        }

        $override = $this->findOverride($doctor, $date);

        if ($override && $override->is_available === false) {
            return collect();
        }

        $workingWindows = $this->resolveWorkingWindows($doctor, $date, $override);

        if ($workingWindows->isEmpty()) {
            return collect();
        }

        $busy = $this->busyRanges($doctor, $date);

        $slots = collect();
        $now = now();

        foreach ($workingWindows as $window) {
            [$start, $end, $duration, $scheduleId] = $window;

            $cursor = $date->copy()->setTimeFromTimeString($start);
            $limit  = $date->copy()->setTimeFromTimeString($end);

            while ($cursor->copy()->addMinutes($duration)->lte($limit)) {
                $slotStart = $cursor->copy();
                $slotEnd   = $cursor->copy()->addMinutes($duration);

                $isPast     = $date->isToday() && $slotStart->lte($now);
                $isOccupied = $this->overlapsBusy($slotStart, $slotEnd, $busy);

                if (! $isPast && ! $isOccupied) {
                    $slots->push(new Slot(
                        $slotStart->format('H:i'),
                        $slotEnd->format('H:i'),
                        $scheduleId,
                    ));
                }

                $cursor->addMinutes($duration);
            }
        }

        return $slots->unique->key()->values();
    }

    /**
     * نزدیک‌ترین روز آینده که حداقل یک اسلات خالی دارد.
     *
     * @return array{date: Carbon, slots: Collection<int, Slot>}|null
     */
    public function getNextAvailableSlot(DoctorProfile $doctor, ?Carbon $from = null, int $searchDays = 60): ?array
    {
        $from ??= today();

        for ($i = 0; $i < $searchDays; $i++) {
            $day   = $from->copy()->addDays($i);
            $slots = $this->getAvailableSlots($doctor, $day);

            if ($slots->isNotEmpty()) {
                return ['date' => $day, 'slots' => $slots];
            }
        }

        return null;
    }

    /**
     * تولید اسلات‌های یک سری‌ی تکرارشونده بر اساس الگو.
     *
     * @return Collection<int, array{date: Carbon, slot: Slot}>
     */
    public function getAvailableSlotsForRecurring(
        DoctorProfile $doctor,
        Carbon $startDate,
        string $frequency,
        int $interval,
        int $occurrences,
        ?string $preferredTime = null,
    ): Collection {
        $result = collect();
        $stepDays = $frequency === 'weekly' ? 7 * $interval : $interval;

        $sessionDate = $startDate->copy();

        for ($n = 0; $n < $occurrences; $n++) {
            $slots = $this->getAvailableSlots($doctor, $sessionDate);

            $slot = $preferredTime
                ? $slots->firstWhere('start', $preferredTime) ?? $slots->first()
                : $slots->first();

            if ($slot) {
                $result->push(['date' => $sessionDate->copy(), 'slot' => $slot]);
            }

            $sessionDate->addDays($stepDays);
        }

        return $result;
    }

    protected function findOverride(DoctorProfile $doctor, Carbon $date): ?ScheduleOverride
    {
        return $doctor->scheduleOverrides()
            ->whereDate('date', $date)
            ->first();
    }

    protected function resolveWorkingWindows(DoctorProfile $doctor, Carbon $date, ?ScheduleOverride $override): Collection
    {
        if ($override && $override->is_available && $override->start_time && $override->end_time) {
            return collect([[
                substr($override->start_time, 0, 5),
                substr($override->end_time, 0, 5),
                $override->slot_duration ?? 15,
                null,
            ]]);
        }

        $dow = self::dayOfWeek($date);

        return $doctor->schedules()
            ->where('day_of_week', $dow)
            ->where('is_active', true)
            ->get()
            ->map(fn (Schedule $s) => [
                substr($s->start_time, 0, 5),
                substr($s->end_time, 0, 5),
                $s->slot_duration,
                $s->id,
            ]);
    }

    /**
     * @return Collection<int, array{0: Carbon, 1: Carbon}>
     */
    protected function busyRanges(DoctorProfile $doctor, Carbon $date): Collection
    {
        return $doctor->appointments()
            ->whereDate('appointment_date', $date)
            ->whereIn('status', AppointmentStatus::blocking())
            ->get(['start_time', 'end_time'])
            ->map(fn ($a) => [
                $date->copy()->setTimeFromTimeString($a->start_time),
                $date->copy()->setTimeFromTimeString($a->end_time),
            ]);
    }

    protected function overlapsBusy(Carbon $start, Carbon $end, Collection $busy): bool
    {
        foreach ($busy as [$bStart, $bEnd]) {
            if ($start->lt($bEnd) && $end->gt($bStart)) {
                return true;
            }
        }
        return false;
    }
}
