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
 * سابقه‌ی ویزیت‌های تکمیل‌شده‌ی پزشک به‌همراه یادداشت‌های ثبت‌شده.
 */
class PatientHistoryWidget extends TableWidget
{
    use ScopesToDoctor;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('سابقه ویزیت‌های تکمیل‌شده')
            ->query(
                static::scopeToDoctor(
                    Appointment::query()
                        ->where('status', AppointmentStatus::Completed->value)
                        ->with(['patientProfile.user'])
                        ->orderByDesc('appointment_date')
                        ->orderByDesc('start_time')
                )
            )
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('هنوز ویزیت تکمیل‌شده‌ای ندارید.')
            ->columns([
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state)),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn (Appointment $record) => $record->guest_name ?? '—')
                    ->searchable(),
                TextColumn::make('medical_notes')->label('یادداشت پزشکی')
                    ->limit(60)->placeholder('—')->wrap(),
            ]);
    }
}
