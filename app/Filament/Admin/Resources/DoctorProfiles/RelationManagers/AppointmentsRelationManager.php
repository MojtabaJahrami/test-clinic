<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\RelationManagers;

use App\Enums\AppointmentStatus;
use App\Filament\Forms\Components\JalaliDatePicker;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'نوبت‌ها';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('appointment_date')->label('تاریخ')->date()->sortable(),
            TextColumn::make('start_time')->label('ساعت'),
            TextColumn::make('patientProfile.user.name')->label('بیمار')->default(fn ($r) => $r->guest_name ?? '—'),
            TextColumn::make('status')->label('وضعیت')->badge()
                ->formatStateUsing(fn ($state) => $state->label())
                ->color(fn ($state) => $state->color()),
        ])
            ->filters([
                SelectFilter::make('status')->label('وضعیت')->options(AppointmentStatus::options()),
                Filter::make('date')->schema([JalaliDatePicker::make('date')->label('تاریخ')->allowPastDates()])
                    ->query(fn ($q, array $data) => $data['date'] ? $q->whereDate('appointment_date', $data['date']) : $q),
            ]);
    }
}
