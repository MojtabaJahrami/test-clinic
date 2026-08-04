<?php

namespace App\Filament\Patient\Resources\MedicalRecords\Pages;

use App\Filament\Patient\Resources\MedicalRecords\MedicalRecordResource;
use Filament\Resources\Pages\ListRecords;

class ListMedicalRecords extends ListRecords
{
    protected static string $resource = MedicalRecordResource::class;

    protected static ?string $title = 'پرونده پزشکی من';
}
