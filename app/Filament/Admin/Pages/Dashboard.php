<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'داشبورد مدیریت';

    public function getWidgets(): array
    {
        return [
            Widgets\TodayStatsWidget::class,
            Widgets\WeeklyIncomeChart::class,
            Widgets\TriageQueueWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
