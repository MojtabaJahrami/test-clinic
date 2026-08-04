<?php

namespace App\Filament\Secretary\Resources\Appointments\Pages;

use App\Filament\Secretary\Resources\Appointments\AppointmentResource;
use Filament\Resources\Pages\EditRecord;

class EditAppointment extends EditRecord
{
    protected static string $resource = AppointmentResource::class;
}
