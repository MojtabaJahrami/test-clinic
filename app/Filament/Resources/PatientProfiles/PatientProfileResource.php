<?php

namespace App\Filament\Resources\PatientProfiles;

use App\Filament\Forms\Components\JalaliDatePicker;
use App\Filament\Resources\PatientProfiles\Pages;
use App\Filament\Resources\PatientProfiles\RelationManagers;
use App\Models\PatientProfile;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PatientProfileResource extends Resource
{
    protected static ?string $model = PatientProfile::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static string|\UnitEnum|null $navigationGroup = 'مدیریت کاربران';
    protected static ?string $modelLabel = 'بیمار';
    protected static ?string $pluralModelLabel = 'بیماران';
    protected static ?string $recordTitleAttribute = 'id';

    public static function getGloballySearchableAttributes(): array
    {
        return ['user.name', 'user.mobile', 'user.national_code'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('پرونده بیمار')->columns(2)->schema([
                Select::make('user_id')->label('کاربر')
                    ->relationship('user', 'name')->searchable()->preload(),
                JalaliDatePicker::make('birth_date')->label('تاریخ تولد')->allowPastDates(),
                TextInput::make('blood_group')->label('گروه خونی'),
                TextInput::make('insurance_type')->label('نوع بیمه'),
                Textarea::make('medical_history')->label('سابقه پزشکی')->columnSpanFull()->rows(4),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('user.name')->label('نام')->searchable()->sortable(),
            TextColumn::make('user.mobile')->label('موبایل')->searchable(),
            TextColumn::make('user.national_code')->label('کد ملی')->searchable(),
            TextColumn::make('insurance_type')->label('بیمه'),
            TextColumn::make('appointments_count')->counts('appointments')->label('تعداد نوبت'),
        ])
        ->recordActions([Actions\EditAction::make(), Actions\ViewAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AppointmentsRelationManager::class,
            RelationManagers\MedicalDocumentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPatientProfiles::route('/'),
            'create' => Pages\CreatePatientProfile::route('/create'),
            'edit'   => Pages\EditPatientProfile::route('/{record}/edit'),
        ];
    }
}
