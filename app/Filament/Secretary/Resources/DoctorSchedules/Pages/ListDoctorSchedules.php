<?php

namespace App\Filament\Secretary\Resources\DoctorSchedules\Pages;

use App\Filament\Secretary\Resources\DoctorSchedules\DoctorScheduleResource;
use Filament\Resources\Pages\ListRecords;

class ListDoctorSchedules extends ListRecords
{
    protected static string $resource = DoctorScheduleResource::class;

    protected static ?string $title = 'برنامه پزشکان';
}
