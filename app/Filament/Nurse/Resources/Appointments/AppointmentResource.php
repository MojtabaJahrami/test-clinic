<?php

namespace App\Filament\Nurse\Resources\Appointments;

use App\Filament\Concerns\AppointmentTable;
use App\Models\Appointment;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * پرستار نوبت‌ها را فقط برای هماهنگی مشاهده می‌کند؛ ایجاد، ویرایش و حذف
 * نوبت در این پنل غیرفعال است.
 */
class AppointmentResource extends Resource
{
    use AppointmentTable;

    protected static ?string $model = Appointment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $modelLabel = 'نوبت';

    protected static ?string $pluralModelLabel = 'نوبت‌ها';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_date', 'desc')
            ->columns(static::appointmentColumns())
            ->filters(static::appointmentFilters());
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['doctorProfile.user', 'patientProfile.user']);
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

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
        ];
    }
}
