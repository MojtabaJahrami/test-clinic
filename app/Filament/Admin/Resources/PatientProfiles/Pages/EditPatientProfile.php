<?php

namespace App\Filament\Admin\Resources\PatientProfiles\Pages;

use App\Filament\Admin\Resources\PatientProfiles\PatientProfileResource;
use Filament\Resources\Pages\EditRecord;

class EditPatientProfile extends EditRecord
{
    protected static string $resource = PatientProfileResource::class;
}
