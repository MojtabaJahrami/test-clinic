<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\AppointmentStatus;
use App\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TodayStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayIncome = Payment::whereDate('paid_at', today())
            ->where('status', PaymentStatus::Paid->value)->sum('amount');

        return [
            Stat::make('نوبت‌های امروز', Appointment::today()->count())
                ->description('کل نوبت‌های ثبت‌شده امروز')
                ->color('info'),
            Stat::make('تکمیل‌شده', Appointment::today()
                ->where('status', AppointmentStatus::Completed->value)->count())
                ->color('success'),
            Stat::make('درآمد امروز', number_format($todayIncome).' ریال')
                ->color('warning'),
            Stat::make('پزشکان فعال', DoctorProfile::active()->count())
                ->color('primary'),
        ];
    }
}
