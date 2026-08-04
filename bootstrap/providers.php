<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\DoctorPanelProvider;
use App\Providers\Filament\NursePanelProvider;
use App\Providers\Filament\PatientPanelProvider;
use App\Providers\Filament\SecretaryPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    SecretaryPanelProvider::class,
    NursePanelProvider::class,
    DoctorPanelProvider::class,
    PatientPanelProvider::class,
];
