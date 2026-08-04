<?php

namespace App\Filament\Nurse\Resources\Patients;

use App\Models\PatientProfile;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * پرستار مشخصات هویتی بیمار را تغییر نمی‌دهد؛ فقط اطلاعات پزشکی
 * (گروه خونی، بیمه، سابقه پزشکی) را به‌روزرسانی می‌کند.
 */
class PatientResource extends Resource
{
    protected static ?string $model = PatientProfile::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'بیمار';

    protected static ?string $pluralModelLabel = 'بیماران';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات پزشکی')->schema([
                Select::make('blood_group')
                    ->label('گروه خونی')
                    ->options(array_combine(
                        ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                        ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                    ))
                    ->native(false),

                Select::make('insurance_type')
                    ->label('نوع بیمه')
                    ->options([
                        'tamin' => 'تأمین اجتماعی',
                        'salamat' => 'بیمه سلامت',
                        'mosallah' => 'نیروهای مسلح',
                        'free' => 'آزاد',
                    ])
                    ->native(false),

                Textarea::make('medical_history')
                    ->label('سابقه پزشکی')
                    ->rows(5)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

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
                TextColumn::make('insurance_type')->label('بیمه')->placeholder('—')->toggleable(),
                TextColumn::make('appointments_count')->label('تعداد نوبت')
                    ->counts('appointments')->badge()->color('info'),
            ])
            ->filters([
                SelectFilter::make('blood_group')->label('گروه خونی')
                    ->options(array_combine(
                        ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                        ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
                    )),
            ])
            ->recordActions([
                Actions\EditAction::make()->label('ثبت اطلاعات پزشکی'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user');
    }

    public static function canCreate(): bool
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
            'index' => Pages\ManagePatients::route('/'),
        ];
    }
}
