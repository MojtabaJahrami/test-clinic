<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\Pages;

use App\Filament\Admin\Resources\DoctorProfiles\DoctorProfileResource;
use Filament\Resources\Pages\EditRecord;

class EditDoctorProfile extends EditRecord
{
    protected static string $resource = DoctorProfileResource::class;
}
