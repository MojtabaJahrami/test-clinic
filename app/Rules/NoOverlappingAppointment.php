<?php

namespace App\Rules;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoOverlappingAppointment implements ValidationRule
{
    public function __construct(
        protected int $doctorProfileId,
        protected string $date,
        protected string $startTime,
        protected string $endTime,
        protected ?int $ignoreId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = Appointment::query()
            ->where('doctor_profile_id', $this->doctorProfileId)
            ->whereDate('appointment_date', $this->date)
            ->whereIn('status', AppointmentStatus::blocking())
            ->when($this->ignoreId, fn ($q) => $q->where('id', '!=', $this->ignoreId))
            ->where('start_time', '<', $this->endTime)
            ->where('end_time', '>', $this->startTime)
            ->exists();

        if ($exists) {
            $fail('این بازه‌ی زمانی قبلاً برای پزشک رزرو شده است. لطفاً زمان دیگری انتخاب کنید.');
        }
    }
}
