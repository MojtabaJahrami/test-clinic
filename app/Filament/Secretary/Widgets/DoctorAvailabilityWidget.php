<?php

namespace App\Filament\Secretary\Widgets;

use App\Models\DoctorProfile;
use App\Services\SlotService;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * ظرفیت خالی پزشکان برای امروز. تعداد اسلات‌ها از همان SlotService موجود
 * خوانده می‌شود تا با منطق رزرو یکسان بماند.
 */
class DoctorAvailabilityWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('ظرفیت خالی پزشکان (امروز)')
            ->query(
                DoctorProfile::query()->active()->with(['user', 'specialty'])
            )
            ->columns([
                TextColumn::make('user.name')->label('پزشک')->searchable(),
                TextColumn::make('specialty.name')->label('تخصص')->badge()->placeholder('—'),
                TextColumn::make('free_slots')->label('اسلات خالی امروز')
                    ->getStateUsing(fn (DoctorProfile $record) => app(SlotService::class)
                        ->getAvailableSlots($record, today())
                        ->count())
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('visit_fee')->label('تعرفه ویزیت')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state).' ریال' : '—')
                    ->toggleable(),
            ]);
    }
}
