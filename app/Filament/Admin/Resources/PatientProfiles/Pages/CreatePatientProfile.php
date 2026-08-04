<?php

namespace App\Filament\Admin\Resources\PatientProfiles\Pages;

use App\Filament\Admin\Resources\PatientProfiles\PatientProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePatientProfile extends CreateRecord
{
    protected static string $resource = PatientProfileResource::class;
}
