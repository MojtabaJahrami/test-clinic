<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\Dashboard;
use App\Filament\Concerns\ClinicPanel;
use BokshornIt\FilamentActivityTimeline\ActivityTimelinePlugin;
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    use ClinicPanel;

    public function panel(Panel $panel): Panel
    {
        $panel = $this->basePanel($panel, 'admin')->default();

        return $this->discoverPanel($panel, 'Admin')
            ->pages([
                Dashboard::class,
            ])
            ->plugin(
                ActivityTimelinePlugin::make()
                    ->navigationGroup('نوبت‌دهی')
                    ->navigationIcon('heroicon-o-clock')
                    ->navigationSort(99)
                    ->placeholder('—')
                    ->modifyQueryUsing(fn ($query) => $query->where('log_name', 'appointment'))
            );
    }
}
