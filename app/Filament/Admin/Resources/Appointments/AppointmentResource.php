<?php

namespace App\Filament\Admin\Resources\Appointments;

use App\Filament\Concerns\AppointmentSchema;
use App\Filament\Concerns\AppointmentTable;
use App\Models\Appointment;
use BokshornIt\FilamentActivityTimeline\Actions\ActivityTimelineAction;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class AppointmentResource extends Resource
{
    use AppointmentSchema;
    use AppointmentTable;

    protected static ?string $model = Appointment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|\UnitEnum|null $navigationGroup = 'نوبت‌دهی';

    protected static ?string $modelLabel = 'نوبت';

    protected static ?string $pluralModelLabel = 'نوبت‌ها';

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
                ActivityTimelineAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PaymentsRelationManager::class,
            RelationManagers\VitalSignsRelationManager::class,
            RelationManagers\MedicalDocumentsRelationManager::class,
        ];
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
