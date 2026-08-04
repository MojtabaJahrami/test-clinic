<?php

namespace App\Filament\Secretary\Pages;

use App\Filament\Secretary\Widgets;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'داشبورد منشی';

    public function getWidgets(): array
    {
        return [
            Widgets\TodayAppointmentsWidget::class,
            Widgets\PendingAppointmentsWidget::class,
            Widgets\DoctorAvailabilityWidget::class,
            Widgets\PatientRegistrationWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
