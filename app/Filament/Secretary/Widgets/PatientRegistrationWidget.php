<?php

namespace App\Filament\Secretary\Widgets;

use App\Models\PatientProfile;
use App\Support\Jalali;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * آخرین بیماران ثبت‌شده — برای پیگیری تکمیل اطلاعات پرونده.
 */
class PatientRegistrationWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('بیماران تازه ثبت‌شده')
            ->query(
                PatientProfile::query()
                    ->with('user')
                    ->latest('id')
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('user.name')->label('نام بیمار')->searchable(),
                TextColumn::make('user.mobile')->label('موبایل'),
                TextColumn::make('blood_group')->label('گروه خونی')->badge()->placeholder('—'),
                TextColumn::make('insurance_type')->label('بیمه')->placeholder('—'),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ]);
    }
}
