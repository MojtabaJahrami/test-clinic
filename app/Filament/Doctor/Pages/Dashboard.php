<?php

namespace App\Filament\Doctor\Pages;

use App\Filament\Doctor\Widgets;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'داشبورد پزشک';

    public function getWidgets(): array
    {
        return [
            Widgets\DoctorPatientsWidget::class,
            Widgets\DoctorTodayAppointmentsWidget::class,
            Widgets\UpcomingAppointmentsWidget::class,
            Widgets\PatientHistoryWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
