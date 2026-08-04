<?php

namespace App\Filament\Nurse\Widgets;

use App\Models\VitalSign;
use App\Support\Jalali;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * آخرین علائم حیاتی ثبت‌شده — برای بازبینی سریع کار شیفت.
 */
class VitalSignsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('آخرین علائم حیاتی ثبت‌شده')
            ->query(
                VitalSign::query()
                    ->with(['appointment.patientProfile.user', 'recordedBy'])
                    ->latest('id')
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('appointment.patientProfile.user.name')->label('بیمار')
                    ->default(fn (VitalSign $record) => $record->appointment?->guest_name ?? '—'),
                TextColumn::make('blood_pressure')->label('فشار خون')->placeholder('—'),
                TextColumn::make('temperature')->label('دما')->placeholder('—'),
                TextColumn::make('weight')->label('وزن')->placeholder('—'),
                TextColumn::make('blood_sugar')->label('قند خون')->placeholder('—'),
                TextColumn::make('recordedBy.name')->label('ثبت‌کننده')->toggleable(),
                TextColumn::make('created_at')->label('زمان ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ]);
    }
}
