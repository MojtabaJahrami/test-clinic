<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\Pages;

use App\Filament\Admin\Resources\DoctorProfiles\DoctorProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDoctorProfile extends CreateRecord
{
    protected static string $resource = DoctorProfileResource::class;
}
