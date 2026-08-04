<?php

namespace App\Filament\Secretary\Resources\Appointments;

use App\Filament\Concerns\AppointmentSchema;
use App\Filament\Concerns\AppointmentTable;
use App\Models\Appointment;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * منشی نوبت‌های همه‌ی پزشکان را مدیریت می‌کند اما اجازه‌ی حذف ندارد
 * (لغو نوبت جای حذف را می‌گیرد تا سابقه حفظ شود).
 */
class AppointmentResource extends Resource
{
    use AppointmentSchema;
    use AppointmentTable;

    protected static ?string $model = Appointment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'نوبت';

    protected static ?string $pluralModelLabel = 'نوبت‌ها';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::staffAppointmentComponents());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_date', 'desc')
            ->columns(static::appointmentColumns())
            ->filters(static::appointmentFilters())
            ->filtersFormColumns(3)
            ->recordActions([
                Actions\EditAction::make(),
                static::completeAction(),
                static::cancelAction(),
                static::rescheduleAction(),
            ]);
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
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
