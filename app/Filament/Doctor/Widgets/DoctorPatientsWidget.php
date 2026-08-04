<?php

namespace App\Filament\Doctor\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DoctorPatientsWidget extends StatsOverviewWidget
{
    use ScopesToDoctor;

    protected function getStats(): array
    {
        $mine = fn () => static::scopeToDoctor(Appointment::query());

        return [
            Stat::make('بیماران من', $mine()
                ->whereNotNull('patient_profile_id')
                ->distinct('patient_profile_id')
                ->count('patient_profile_id'))
                ->description('تعداد بیماران یکتا')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('primary'),

            Stat::make('نوبت‌های امروز', $mine()->today()->count())
                ->color('info'),

            Stat::make('ویزیت‌های تکمیل‌شده', $mine()
                ->where('status', AppointmentStatus::Completed->value)->count())
                ->color('success'),

            Stat::make('در انتظار من', $mine()
                ->whereIn('status', AppointmentStatus::blocking())
                ->whereDate('appointment_date', '>=', today())
                ->count())
                ->color('warning'),
        ];
    }
}
