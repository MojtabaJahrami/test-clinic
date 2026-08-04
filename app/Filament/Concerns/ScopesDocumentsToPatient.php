<?php

namespace App\Filament\Concerns;

use App\Models\Appointment;
use App\Models\PatientProfile;
use Illuminate\Database\Eloquent\Builder;

/**
 * اسناد پزشکی متعلق به بیمار وارد‌شده: اسنادِ پروفایل خودش و اسنادِ نوبت‌های خودش.
 */
trait ScopesDocumentsToPatient
{
    use ScopesToPatient;

    protected static function scopeDocumentsToPatient(Builder $query): Builder
    {
        $patientProfileId = static::currentPatientProfileId();

        if ($patientProfileId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $q) use ($patientProfileId): void {
            $q->where(function (Builder $inner) use ($patientProfileId): void {
                $inner->where('documentable_type', PatientProfile::class)
                    ->where('documentable_id', $patientProfileId);
            })->orWhere(function (Builder $inner) use ($patientProfileId): void {
                $inner->where('documentable_type', Appointment::class)
                    ->whereIn('documentable_id', Appointment::query()
                        ->select('id')
                        ->where('patient_profile_id', $patientProfileId));
            });
        });
    }
}
