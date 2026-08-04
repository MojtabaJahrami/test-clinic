<?php

namespace App\Providers\Filament;

use App\Filament\Concerns\ClinicPanel;
use App\Filament\Secretary\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class SecretaryPanelProvider extends PanelProvider
{
    use ClinicPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->discoverPanel($this->basePanel($panel, 'secretary'), 'Secretary')
            ->brandName('پنل منشی')
            ->pages([
                Dashboard::class,
            ]);
    }
}
