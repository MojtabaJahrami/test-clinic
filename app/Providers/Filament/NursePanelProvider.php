<?php

namespace App\Providers\Filament;

use App\Filament\Concerns\ClinicPanel;
use App\Filament\Nurse\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class NursePanelProvider extends PanelProvider
{
    use ClinicPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->discoverPanel($this->basePanel($panel, 'nurse'), 'Nurse')
            ->brandName('پنل پرستار')
            ->pages([
                Dashboard::class,
            ]);
    }
}
