<?php

// namespace App\Filament\Resources\Appointments\Pages;

// use Filament\Resources\Pages\ListRecords;

// class ListAppointments extends ListRecords
// {
//     protected static string $resource = \App\Filament\Resources\Appointments\AppointmentResource::class;
// }


namespace App\Filament\Resources\Appointments\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
