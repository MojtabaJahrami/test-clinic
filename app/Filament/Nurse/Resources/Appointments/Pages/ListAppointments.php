<?php

namespace App\Filament\Nurse\Resources\Appointments\Pages;

use App\Filament\Nurse\Resources\Appointments\AppointmentResource;
use Filament\Resources\Pages\ListRecords;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected static ?string $title = 'نوبت‌ها';
}
