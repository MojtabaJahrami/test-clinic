<?php

namespace App\Filament\Concerns;

use App\Models\Appointment;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * محدودسازی داده‌ها به پزشک وارد‌شده.
 *
 * مدیر برای پشتیبانی به پنل پزشک دسترسی دارد ولی پروفایل پزشک ندارد؛ در آن
 * حالت محدودیتی اعمال نمی‌شود. اگر کاربر نه پزشک باشد و نه مدیر، هیچ رکوردی
 * برنمی‌گردد (به‌جای آن‌که ناخواسته همه‌چیز دیده شود).
 */
trait ScopesToDoctor
{
    protected static function scopeToDoctor(Builder $query, string $column = 'doctor_profile_id'): Builder
    {
        /** @var User|null $user */
        $user = auth()->user();

        $doctorProfileId = $user?->doctorProfileId();

        if ($doctorProfileId !== null) {
            return $query->where($column, $doctorProfileId);
        }

        if ($user?->isAdmin()) {
            return $query;
        }

        return $query->whereRaw('1 = 0');
    }

    protected static function currentDoctorProfileId(): ?int
    {
        return auth()->user()?->doctorProfileId();
    }

    /**
     * اسناد پزشکی مرتبط با پزشک: اسنادِ نوبت‌های خودش، یا اسنادِ پروفایل
     * بیمارانی که با او نوبت داشته‌اند.
     */
    protected static function scopeDocumentsToDoctor(Builder $query): Builder
    {
        $doctorProfileId = static::currentDoctorProfileId();

        if ($doctorProfileId === null) {
            return auth()->user()?->isAdmin() ? $query : $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $q) use ($doctorProfileId): void {
            $q->where(function (Builder $inner) use ($doctorProfileId): void {
                $inner->where('documentable_type', Appointment::class)
                    ->whereIn('documentable_id', Appointment::query()
                        ->select('id')
                        ->where('doctor_profile_id', $doctorProfileId));
            })->orWhere(function (Builder $inner) use ($doctorProfileId): void {
                $inner->where('documentable_type', PatientProfile::class)
                    ->whereIn('documentable_id', Appointment::query()
                        ->select('patient_profile_id')
                        ->where('doctor_profile_id', $doctorProfileId)
                        ->whereNotNull('patient_profile_id'));
            });
        });
    }

    /** فهرست بیماران این پزشک برای Selectها. */
    protected static function doctorPatientOptions(): array
    {
        $doctorProfileId = static::currentDoctorProfileId();

        return PatientProfile::query()
            ->with('user')
            ->when(
                $doctorProfileId !== null,
                fn ($q) => $q->whereHas('appointments', fn (Builder $inner) => $inner->where('doctor_profile_id', $doctorProfileId)),
                fn ($q) => auth()->user()?->isAdmin() ? $q : $q->whereRaw('1 = 0'),
            )
            ->get()
            ->pluck('user.name', 'id')
            ->all();
    }
}
