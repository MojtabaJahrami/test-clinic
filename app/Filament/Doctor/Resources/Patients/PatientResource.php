<?php

namespace App\Filament\Doctor\Resources\Patients;

use App\Filament\Concerns\ScopesToDoctor;
use App\Models\PatientProfile;
use App\Support\Jalali;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * بیمارانی که حداقل یک نوبت با این پزشک داشته‌اند. فقط مشاهده؛ ویرایش پرونده
 * از طریق منابع «پرونده‌های پزشکی» انجام می‌شود.
 */
class PatientResource extends Resource
{
    use ScopesToDoctor;

    protected static ?string $model = PatientProfile::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'بیمار من';

    protected static ?string $pluralModelLabel = 'بیماران من';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('user.name')->label('نام بیمار')->searchable()->sortable(),
                TextColumn::make('user.mobile')->label('موبایل')->searchable(),
                TextColumn::make('birth_date')->label('تاریخ تولد')
                    ->formatStateUsing(fn ($state) => Jalali::date($state) ?? '—'),
                TextColumn::make('blood_group')->label('گروه خونی')->badge()->placeholder('—'),
                TextColumn::make('appointments_count')->label('نوبت‌ها با من')->badge()->color('info'),
                TextColumn::make('medical_history')->label('سابقه پزشکی')
                    ->limit(50)->placeholder('—')->toggleable(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $doctorProfileId = static::currentDoctorProfileId();

        $query = parent::getEloquentQuery()->with('user');

        if ($doctorProfileId === null) {
            // مدیر همه را می‌بیند؛ سایر نقش‌ها هیچ‌کدام.
            return auth()->user()?->isAdmin()
                ? $query->withCount('appointments')
                : $query->whereRaw('1 = 0');
        }

        return $query
            ->whereHas('appointments', fn (Builder $q) => $q->where('doctor_profile_id', $doctorProfileId))
            ->withCount(['appointments' => fn (Builder $q) => $q->where('doctor_profile_id', $doctorProfileId)]);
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
            'index' => Pages\ListPatients::route('/'),
        ];
    }
}
