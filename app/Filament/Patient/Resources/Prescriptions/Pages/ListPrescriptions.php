<?php

namespace App\Filament\Patient\Resources\Prescriptions\Pages;

use App\Filament\Patient\Resources\Prescriptions\PrescriptionResource;
use Filament\Resources\Pages\ListRecords;

class ListPrescriptions extends ListRecords
{
    protected static string $resource = PrescriptionResource::class;

    protected static ?string $title = 'نسخه‌های من';
}
