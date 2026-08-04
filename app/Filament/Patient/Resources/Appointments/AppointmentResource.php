<?php

namespace App\Filament\Patient\Resources\Appointments;

use App\Enums\AppointmentStatus;
use App\Filament\Concerns\AppointmentSchema;
use App\Filament\Concerns\ScopesToPatient;
use App\Models\Appointment;
use App\Support\Jalali;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * پرتال بیمار: مشاهده‌ی نوبت‌های خود، رزرو نوبت جدید و لغو نوبت در چارچوب
 * قاعده‌ی isCancellableByPatient (که در AppointmentPolicy::cancel اعمال می‌شود).
 */
class AppointmentResource extends Resource
{
    use AppointmentSchema;
    use ScopesToPatient;

    protected static ?string $model = Appointment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'نوبت';

    protected static ?string $pluralModelLabel = 'نوبت‌های من';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::patientBookingComponents());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_date', 'desc')
            ->columns([
                TextColumn::make('doctorProfile.user.name')->label('پزشک')->searchable(),
                TextColumn::make('doctorProfile.specialty.name')->label('تخصص')->badge()->toggleable(),
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))
                    ->description(fn (Appointment $record) => Jalali::dayName($record->appointment_date))
                    ->sortable(),
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state, Appointment $record) => substr((string) $state, 0, 5).' تا '.substr((string) $record->end_time, 0, 5)),
                TextColumn::make('status')->label('وضعیت')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => $state?->color()),
                TextColumn::make('cancellation_reason')->label('علت لغو')
                    ->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('وضعیت')
                    ->options(AppointmentStatus::options())
                    ->multiple(),
                Filter::make('upcoming')
                    ->label('نوبت‌های آینده')
                    ->query(fn (Builder $query) => $query
                        ->whereDate('appointment_date', '>=', today())
                        ->whereIn('status', AppointmentStatus::blocking())),
            ])
            ->recordActions([
                static::cancelAction(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeToPatient(
            parent::getEloquentQuery()->with(['doctorProfile.user', 'doctorProfile.specialty']),
        );
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
        ];
    }
}
