<?php

namespace App\Rules;

use App\Models\Appointment;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MinTimeBeforeCancel implements ValidationRule
{
    public function __construct(
        protected Appointment $appointment,
        protected int $minHours = 24,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $hoursLeft = now()->diffInHours($this->appointment->startsAt(), false);

        if ($hoursLeft < $this->minHours) {
            $fail("لغو یا جابه‌جایی نوبت تنها تا {$this->minHours} ساعت پیش از زمان نوبت امکان‌پذیر است.");
        }
    }
}
