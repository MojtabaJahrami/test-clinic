<?php

namespace App\Filament\Secretary\Resources\DoctorSchedules;

use App\Models\DoctorProfile;
use App\Models\Schedule;
use Filament\Resources\Resource;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * نمای فقط-خواندنی برنامه‌ی هفتگی پزشکان؛ منشی برای هماهنگی نوبت‌ها از آن
 * استفاده می‌کند. تغییر برنامه فقط در پنل مدیر ممکن است.
 */
class DoctorScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $modelLabel = 'برنامه پزشک';

    protected static ?string $pluralModelLabel = 'برنامه پزشکان';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('day_of_week')
            ->columns([
                TextColumn::make('doctorProfile.user.name')->label('پزشک')->searchable()->sortable(),
                TextColumn::make('doctorProfile.specialty.name')->label('تخصص')->badge(),
                TextColumn::make('day_of_week')->label('روز')
                    ->formatStateUsing(fn ($state) => Schedule::DAYS[$state] ?? '—')
                    ->sortable(),
                TextColumn::make('start_time')->label('از ساعت'),
                TextColumn::make('end_time')->label('تا ساعت'),
                TextColumn::make('slot_duration')->label('مدت هر نوبت')
                    ->formatStateUsing(fn ($state) => $state.' دقیقه'),
                IconColumn::make('is_active')->label('فعال')->boolean(),
            ])
            ->filters([
                SelectFilter::make('doctor_profile_id')->label('پزشک')
                    ->options(fn () => DoctorProfile::with('user')->get()->pluck('user.name', 'id')->all())
                    ->searchable(),
                SelectFilter::make('day_of_week')->label('روز هفته')
                    ->options(Schedule::DAYS)
                    ->multiple(),
                TernaryFilter::make('is_active')->label('وضعیت فعال'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['doctorProfile.user', 'doctorProfile.specialty']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDoctorSchedules::route('/'),
        ];
    }
}
