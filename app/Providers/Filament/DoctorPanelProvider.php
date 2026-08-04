<?php

namespace App\Providers\Filament;

use App\Filament\Concerns\ClinicPanel;
use App\Filament\Doctor\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class DoctorPanelProvider extends PanelProvider
{
    use ClinicPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->discoverPanel($this->basePanel($panel, 'doctor'), 'Doctor')
            ->brandName('پنل پزشک')
            ->pages([
                Dashboard::class,
            ]);
    }
}
