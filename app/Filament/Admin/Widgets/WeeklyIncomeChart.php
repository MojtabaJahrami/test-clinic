<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Support\Jalali;
use Filament\Widgets\ChartWidget;

class WeeklyIncomeChart extends ChartWidget
{
    protected ?string $heading = 'درآمد ۷ روز گذشته';

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $labels[] = Jalali::date($day, 'm/d');
            $data[] = Payment::whereDate('paid_at', $day)
                ->where('status', PaymentStatus::Paid->value)->sum('amount');
        }

        return [
            'datasets' => [[
                'label' => 'درآمد (ریال)',
                'data' => $data,
                'borderColor' => '#2C9A8F',
                'backgroundColor' => 'rgba(44,154,143,0.1)',
                'fill' => true,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
