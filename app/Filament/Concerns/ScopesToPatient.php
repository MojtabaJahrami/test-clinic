<?php

namespace App\Filament\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * محدودسازی داده‌ها به بیمار وارد‌شده. پنل بیمار فقط برای نقش patient باز است،
 * پس اگر پروفایل بیمار وجود نداشته باشد هیچ رکوردی برنمی‌گردد.
 */
trait ScopesToPatient
{
    protected static function scopeToPatient(Builder $query, string $column = 'patient_profile_id'): Builder
    {
        /** @var User|null $user */
        $user = auth()->user();

        $patientProfileId = $user?->patientProfileId();

        if ($patientProfileId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where($column, $patientProfileId);
    }

    protected static function currentPatientProfileId(): ?int
    {
        return auth()->user()?->patientProfileId();
    }
}
