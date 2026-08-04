<?php

namespace App\Filament\Nurse\Resources\VitalSigns\Pages;

use App\Filament\Nurse\Resources\VitalSigns\VitalSignResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageVitalSigns extends ManageRecords
{
    protected static string $resource = VitalSignResource::class;

    protected static ?string $title = 'علائم حیاتی';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('ثبت علائم حیاتی')
                ->mutateDataUsing(function (array $data): array {
                    $data['recorded_by'] = auth()->id();

                    return $data;
                }),
        ];
    }
}
