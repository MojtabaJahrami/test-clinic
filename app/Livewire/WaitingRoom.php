<?php

namespace App\Livewire;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Services\SlotService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'اتاق انتظار'])]
class WaitingRoom extends Component
{
    /** مدت پیش‌فرض ویزیت وقتی نه برنامه‌ی هفتگی و نه نوبت واقعی راهنمای ما نباشد. */
    private const FALLBACK_DURATION = 15;

    #[Url(as: 'doctor', except: null)]
    public ?int $doctorFilter = null;

    /** جستجوی «نوبت من» بر اساس موبایل. */
    public string $trackMobile = '';

    public bool $trackSearched = false;

    /** نتیجه‌ی جستجو؛ null یعنی نوبتی برای این شماره پیدا نشد. */
    public ?array $trackResult = null;

    /**
     * پیدا کردن نوبت امروزِ متعلق به یک شماره موبایل و جای آن در صف.
     */
    public function trackAppointment(): void
    {
        $this->validate(
            ['trackMobile' => ['required', 'regex:/^09\d{9}$/']],
            [
                'trackMobile.required' => 'شماره موبایل را وارد کنید.',
                'trackMobile.regex'    => 'شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود.',
            ]
        );

        $this->trackSearched = true;
        $this->trackResult   = null;

        $mobile = $this->trackMobile;

        $appointment = $this->todayAppointments()
            ->first(fn (Appointment $a) => $a->guest_mobile === $mobile
                || $a->patientProfile?->user?->mobile === $mobile);

        if (! $appointment) {
            return;
        }

        $queue = $this->doctorQueues()->get($appointment->doctor_profile_id);

        // نوبت انجام‌شده دیگر در صف نیست؛ فقط وضعیتش را نشان می‌دهیم.
        $position = $queue
            ? $queue['queue']->values()->search(fn (Appointment $a) => $a->is($appointment))
            : false;

        $ahead = $position === false ? 0 : $position;

        $this->trackResult = [
            'appointment' => $appointment,
            'doctor'      => $appointment->doctorProfile?->user?->name,
            'position'    => $position === false ? null : $ahead + 1,
            'ahead'       => $ahead,
            'wait'        => $ahead * ($queue['avgDuration'] ?? self::FALLBACK_DURATION)
                + ($queue['delayMinutes'] ?? 0),
            'isCurrent'   => (bool) $queue && $queue['current']?->is($appointment),
        ];
    }

    public function clearTrack(): void
    {
        $this->reset(['trackMobile', 'trackSearched', 'trackResult']);
        $this->resetValidation();
    }

    /**
     * نوبت‌های امروز (به‌جز لغوشده‌ها) با تمام روابط لازم — یک کوئری، بدون N+1.
     *
     * @return Collection<int, Appointment>
     */
    public function todayAppointments(): Collection
    {
        return once(fn () => Appointment::today()
            ->whereIn('status', [
                AppointmentStatus::Pending->value,
                AppointmentStatus::Confirmed->value,
                AppointmentStatus::Completed->value,
            ])
            ->orderBy('start_time')
            ->with([
                'doctorProfile.user',
                'doctorProfile.specialty',
                'patientProfile.user',
            ])
            ->get());
    }

    /**
     * صف هر پزشک به‌همراه نوبت جاری، نفر بعدی، پیشرفت و تأخیر.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function doctorQueues(): Collection
    {
        return once(fn () => $this->todayAppointments()
            ->groupBy('doctor_profile_id')
            ->map(fn (Collection $items) => $this->buildQueue($items))
            ->sortBy('doctorName')
            ->values()
            ->keyBy('doctorId'));
    }

    /**
     * @param  Collection<int, Appointment>  $items
     * @return array<string, mixed>
     */
    private function buildQueue(Collection $items): array
    {
        $doctor    = $items->first()->doctorProfile;
        $completed = $items->filter(fn (Appointment $a) => $a->status === AppointmentStatus::Completed);
        $queue     = $items->reject(fn (Appointment $a) => $a->status === AppointmentStatus::Completed)->values();

        $current = $this->resolveCurrent($queue);
        $next    = $current
            ? $queue->first(fn (Appointment $a) => $a->startsAt()->gt($current->startsAt()))
            : $queue->first();

        return [
            'doctorId'     => $doctor->id,
            'doctorName'   => $doctor->user?->name,
            'specialty'    => $doctor->specialty?->name,
            'total'        => $items->count(),
            'completed'    => $completed->count(),
            'queue'        => $queue,
            'current'      => $current,
            'next'         => $next,
            'progress'     => $items->count() ? (int) round($completed->count() / $items->count() * 100) : 0,
            'delayMinutes' => $current && now()->gt($current->startsAt())
                ? (int) now()->diffInMinutes($current->startsAt(), true)
                : 0,
            'avgDuration'  => $this->averageDuration($doctor, $items),
        ];
    }

    /**
     * نوبت «در حال ویزیت»: نوبتی که اکنون در بازه‌ی زمانی آن هستیم،
     * و اگر چنین نوبتی نبود، آخرین نوبتی که زمانش گذشته ولی هنوز انجام نشده (عقب‌افتاده).
     *
     * @param  Collection<int, Appointment>  $queue
     */
    private function resolveCurrent(Collection $queue): ?Appointment
    {
        $now = now();

        return $queue->first(fn (Appointment $a) => $now->betweenIncluded($a->startsAt(), $a->endsAt()))
            ?? $queue->last(fn (Appointment $a) => $a->startsAt()->lte($now));
    }

    /**
     * میانگین مدت ویزیت: اول از برنامه‌ی هفتگی پزشک، بعد از نوبت‌های واقعی امروز.
     *
     * @param  Collection<int, Appointment>  $items
     */
    private function averageDuration(\App\Models\DoctorProfile $doctor, Collection $items): int
    {
        $fromSchedule = Schedule::query()
            ->where('doctor_profile_id', $doctor->id)
            ->where('day_of_week', SlotService::dayOfWeek(today()))
            ->where('is_active', true)
            ->value('slot_duration');

        if ($fromSchedule) {
            return (int) $fromSchedule;
        }

        $fromAppointments = $items
            ->map(fn (Appointment $a) => $a->startsAt()->diffInMinutes($a->endsAt(), true))
            ->filter()
            ->avg();

        return (int) round($fromAppointments ?: self::FALLBACK_DURATION);
    }

    /**
     * آمار کلی امروز برای کارت‌های بالای صفحه.
     *
     * @return array<string, int>
     */
    public function stats(): array
    {
        $queues = $this->doctorQueues();
        $delays = $queues->pluck('delayMinutes')->filter();

        return [
            'total'     => (int) $queues->sum('total'),
            'completed' => (int) $queues->sum('completed'),
            'remaining' => (int) $queues->sum(fn (array $q) => $q['queue']->count()),
            'inVisit'   => $queues->filter(fn (array $q) => $q['current'] !== null)->count(),
            'doctors'   => $queues->count(),
            'avgDelay'  => $delays->isEmpty() ? 0 : (int) round($delays->avg()),
            'wait'      => (int) $queues->max(
                fn (array $q) => max(0, $q['queue']->count() - 1) * $q['avgDuration'] + $q['delayMinutes']
            ),
        ];
    }

    public function render()
    {
        $queues = $this->doctorQueues();

        return view('livewire.waiting-room', [
            'queues'  => $this->doctorFilter
                ? $queues->filter(fn (array $q) => $q['doctorId'] === $this->doctorFilter)
                : $queues,
            'doctors' => $queues->map(fn (array $q) => [
                'id'        => $q['doctorId'],
                'name'      => $q['doctorName'],
                'remaining' => $q['queue']->count(),
            ])->values(),
            'stats'   => $this->stats(),
        ]);
    }
}
