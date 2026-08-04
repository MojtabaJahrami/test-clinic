<?php

namespace App\Filament\Doctor\Resources\Appointments;

use App\Filament\Concerns\AppointmentSchema;
use App\Filament\Concerns\AppointmentTable;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\Appointment;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * نوبت‌های خود پزشک. پزشک نوبت نمی‌سازد و حذف نمی‌کند؛ فقط یادداشت پزشکی ثبت
 * می‌کند و نوبت را «انجام شده» یا «لغو شده» می‌کند.
 */
class AppointmentResource extends Resource
{
    use AppointmentSchema;
    use AppointmentTable;
    use ScopesToDoctor;

    protected static ?string $model = Appointment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'نوبت من';

    protected static ?string $pluralModelLabel = 'نوبت‌های من';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('یادداشت پزشکی')->schema([
                Textarea::make('medical_notes')
                    ->label('شرح معاینه و دستورات')
                    ->rows(8)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_date', 'desc')
            // ستون پزشک حذف می‌شود؛ همه‌ی رکوردها متعلق به خود پزشک است.
            ->columns(static::appointmentColumns(withDoctor: false))
            ->filters(static::appointmentFilters(withDoctor: false))
            ->recordActions([
                Actions\EditAction::make()->label('یادداشت پزشکی'),
                static::completeAction(),
                static::cancelAction(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeToDoctor(
            parent::getEloquentQuery()->with(['patientProfile.user', 'doctorProfile.user']),
        );
    }

    public static function canCreate(): bool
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
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
