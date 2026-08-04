<?php

namespace App\Providers\Filament;

use App\Filament\Concerns\ClinicPanel;
use App\Filament\Patient\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class PatientPanelProvider extends PanelProvider
{
    use ClinicPanel;

    public function panel(Panel $panel): Panel
    {
        // ثبت‌نام آزاد فعال نیست؛ بیماران توسط منشی/مدیر ثبت می‌شوند.
        return $this->discoverPanel($this->basePanel($panel, 'patient'), 'Patient')
            ->brandName('پرتال بیمار')
            ->passwordReset()
            ->profile(isSimple: false)
            ->pages([
                Dashboard::class,
            ]);
    }
}
