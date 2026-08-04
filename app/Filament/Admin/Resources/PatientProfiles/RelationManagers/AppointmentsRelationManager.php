<?php

namespace App\Filament\Admin\Resources\PatientProfiles\RelationManagers;

use App\Enums\AppointmentStatus;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'نوبت‌های بیمار';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('appointment_date')->label('تاریخ')->date()->sortable(),
            TextColumn::make('start_time')->label('ساعت'),
            TextColumn::make('doctorProfile.user.name')->label('پزشک'),
            TextColumn::make('status')->label('وضعیت')->badge()
                ->formatStateUsing(fn ($s) => $s->label())
                ->color(fn ($s) => $s->color()),
        ])->filters([
            SelectFilter::make('status')->label('وضعیت')->options(AppointmentStatus::options()),
        ]);
    }
}
