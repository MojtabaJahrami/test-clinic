<?php

namespace App\Filament\Resources\DoctorProfiles;

use App\Filament\Resources\DoctorProfiles\Pages;
use App\Filament\Resources\DoctorProfiles\RelationManagers;
use App\Models\DoctorProfile;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DoctorProfileResource extends Resource
{
    protected static ?string $model = DoctorProfile::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';
    protected static string|\UnitEnum|null $navigationGroup = 'مدیریت درمانی';
    protected static ?string $modelLabel = 'پزشک';
    protected static ?string $pluralModelLabel = 'پزشکان';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات پزشک')->columns(2)->schema([
                Select::make('user_id')
                    ->label('کاربر')
                    ->relationship('user', 'name')
                    ->searchable()->preload()->required(),
                Select::make('specialty_id')
                    ->label('تخصص')
                    ->relationship('specialty', 'name')
                    ->searchable()->preload()->required(),
                TextInput::make('medical_license_number')
                    ->label('شماره نظام پزشکی')->required()->unique(ignoreRecord: true),
                TextInput::make('visit_fee')
                    ->label('هزینه ویزیت (ریال)')->numeric()->required()->default(0),
                Toggle::make('is_active')->label('فعال')->default(true),
                Textarea::make('bio')->label('بیوگرافی')->columnSpanFull()->rows(4),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('نام پزشک')->searchable()->sortable(),
                TextColumn::make('specialty.name')->label('تخصص')->badge()->sortable(),
                TextColumn::make('medical_license_number')->label('نظام پزشکی')->searchable(),
                TextColumn::make('visit_fee')->label('ویزیت')
                    ->formatStateUsing(fn ($state) => number_format($state) . ' ریال')->sortable(),
                TextColumn::make('average_rating')->label('امتیاز')->badge()->color('warning')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 1)),
                IconColumn::make('is_active')->label('فعال')->boolean(),
            ])
            ->filters([
                SelectFilter::make('specialty_id')->label('تخصص')->relationship('specialty', 'name'),
                TernaryFilter::make('is_active')->label('وضعیت فعال'),
            ])
            ->recordActions([Actions\EditAction::make(), Actions\ViewAction::make()])
            ->toolbarActions([Actions\BulkActionGroup::make([Actions\DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SchedulesRelationManager::class,
            RelationManagers\ScheduleOverridesRelationManager::class,
            RelationManagers\AppointmentsRelationManager::class,
            RelationManagers\ReviewsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDoctorProfiles::route('/'),
            'create' => Pages\CreateDoctorProfile::route('/create'),
            'edit'   => Pages\EditDoctorProfile::route('/{record}/edit'),
        ];
    }
}
