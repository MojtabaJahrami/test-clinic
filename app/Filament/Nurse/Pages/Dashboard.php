<?php

namespace App\Filament\Nurse\Pages;

use App\Filament\Nurse\Widgets;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'داشبورد پرستار';

    public function getWidgets(): array
    {
        return [
            Widgets\TodayPatientsWidget::class,
            Widgets\WaitingPatientsWidget::class,
            Widgets\VitalSignsWidget::class,
            Widgets\RecentMedicalRecordsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
