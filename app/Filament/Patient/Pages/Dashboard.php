<?php

namespace App\Filament\Patient\Pages;

use App\Filament\Patient\Widgets;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'پرتال من';

    public function getWidgets(): array
    {
        return [
            Widgets\MyUpcomingAppointmentsWidget::class,
            Widgets\MyDoctorsWidget::class,
            Widgets\MyPrescriptionsWidget::class,
            Widgets\MyMedicalRecordsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
