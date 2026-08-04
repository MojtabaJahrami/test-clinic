<?php

namespace App\Filament\Nurse\Resources\Patients\Pages;

use App\Filament\Nurse\Resources\Patients\PatientResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePatients extends ManageRecords
{
    protected static string $resource = PatientResource::class;

    protected static ?string $title = 'بیماران';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
