<?php

namespace App\Filament\Doctor\Resources\Prescriptions\Pages;

use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Doctor\Resources\Prescriptions\PrescriptionResource;
use App\Models\MedicalDocument;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePrescriptions extends ManageRecords
{
    use MedicalDocumentSchema;

    protected static string $resource = PrescriptionResource::class;

    protected static ?string $title = 'نسخه‌ها';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('نسخه جدید')
                ->mutateDataUsing(function (array $data): array {
                    $data['uploaded_by'] = auth()->id();

                    return $data;
                })
                ->after(fn (MedicalDocument $record, array $data) => static::attachUploadedFile($record, $data)),
        ];
    }
}
