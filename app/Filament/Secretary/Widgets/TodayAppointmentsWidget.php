<?php

namespace App\Filament\Secretary\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\PatientProfile;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TodayAppointmentsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = Appointment::query()->today();

        return [
            Stat::make('نوبت‌های امروز', (clone $today)->count())
                ->description('کل نوبت‌های ثبت‌شده برای امروز')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('info'),

            Stat::make('تأییدشده', (clone $today)
                ->where('status', AppointmentStatus::Confirmed->value)->count())
                ->color('success'),

            Stat::make('لغوشده امروز', (clone $today)
                ->where('status', AppointmentStatus::Cancelled->value)->count())
                ->color('danger'),

            Stat::make('بیماران ثبت‌شده امروز', PatientProfile::whereDate('created_at', today())->count())
                ->color('primary'),
        ];
    }
}
