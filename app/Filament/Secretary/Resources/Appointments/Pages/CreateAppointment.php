<?php

namespace App\Filament\Secretary\Resources\Appointments\Pages;

use App\Filament\Secretary\Resources\Appointments\AppointmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointment extends CreateRecord
{
    protected static string $resource = AppointmentResource::class;
}
