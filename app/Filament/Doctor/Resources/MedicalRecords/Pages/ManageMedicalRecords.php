<?php

namespace App\Filament\Doctor\Resources\MedicalRecords\Pages;

use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Doctor\Resources\MedicalRecords\MedicalRecordResource;
use App\Models\MedicalDocument;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageMedicalRecords extends ManageRecords
{
    use MedicalDocumentSchema;

    protected static string $resource = MedicalRecordResource::class;

    protected static ?string $title = 'پرونده‌های پزشکی';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('ثبت سند جدید')
                ->mutateDataUsing(function (array $data): array {
                    $data['uploaded_by'] = auth()->id();

                    return $data;
                })
                ->after(fn (MedicalDocument $record, array $data) => static::attachUploadedFile($record, $data)),
        ];
    }
}
