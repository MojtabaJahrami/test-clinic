<?php

namespace App\Filament\Patient\Resources\Appointments\Pages;

use App\Filament\Patient\Resources\Appointments\AppointmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected static ?string $title = 'نوبت‌های من';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('رزرو نوبت جدید'),
        ];
    }
}
