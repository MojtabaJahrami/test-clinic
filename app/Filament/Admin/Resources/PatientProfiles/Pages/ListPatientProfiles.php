<?php

namespace App\Filament\Admin\Resources\PatientProfiles\Pages;

use App\Filament\Admin\Resources\PatientProfiles\PatientProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPatientProfiles extends ListRecords
{
    protected static string $resource = PatientProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
