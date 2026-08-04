<?php

namespace App\Filament\Nurse\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\VitalSign;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TodayPatientsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = Appointment::query()->today();

        return [
            Stat::make('بیماران امروز', (clone $today)
                ->whereIn('status', AppointmentStatus::blocking())->count())
                ->description('نوبت‌های فعال امروز')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info'),

            Stat::make('در انتظار تریاژ', (clone $today)
                ->where('status', AppointmentStatus::Confirmed->value)
                ->whereDoesntHave('vitalSigns')->count())
                ->color('warning'),

            Stat::make('علائم ثبت‌شده امروز', VitalSign::whereDate('created_at', today())->count())
                ->color('success'),

            Stat::make('ثبت‌شده توسط من', VitalSign::whereDate('created_at', today())
                ->where('recorded_by', auth()->id())->count())
                ->color('primary'),
        ];
    }
}
