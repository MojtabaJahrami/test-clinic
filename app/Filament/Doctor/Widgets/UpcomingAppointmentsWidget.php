<?php

namespace App\Filament\Doctor\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\Appointment;
use App\Support\Jalali;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * نوبت‌های آینده (بعد از امروز) برای برنامه‌ریزی پزشک.
 */
class UpcomingAppointmentsWidget extends TableWidget
{
    use ScopesToDoctor;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('نوبت‌های آینده')
            ->query(
                static::scopeToDoctor(
                    Appointment::query()
                        ->whereDate('appointment_date', '>', today())
                        ->whereIn('status', AppointmentStatus::blocking())
                        ->with(['patientProfile.user'])
                        ->orderBy('appointment_date')
                        ->orderBy('start_time')
                )
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('نوبت آینده‌ای ثبت نشده است.')
            ->columns([
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))
                    ->description(fn (Appointment $record) => Jalali::dayName($record->appointment_date)),
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state) => substr((string) $state, 0, 5)),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn (Appointment $record) => $record->guest_name ?? '—'),
                TextColumn::make('status')->label('وضعیت')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => $state?->color()),
            ]);
    }
}
