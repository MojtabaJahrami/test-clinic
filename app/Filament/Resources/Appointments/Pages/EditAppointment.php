<?php

namespace App\Filament\Resources\Appointments\Pages;

use BokshornIt\FilamentActivityTimeline\Actions\ActivityTimelineAction;
use Filament\Resources\Pages\EditRecord;

class EditAppointment extends EditRecord
{
    protected static string $resource = \App\Filament\Resources\Appointments\AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ActivityTimelineAction::make(),
        ];
    }
}
