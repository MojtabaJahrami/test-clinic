<?php

namespace App\Filament\Nurse\Resources\VitalSigns;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\VitalSign;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * ثبت علائم حیاتی توسط پرستار. فقط نوبت‌های فعال (در انتظار/تأیید شده)
 * برای ثبت قابل انتخاب هستند.
 */
class VitalSignResource extends Resource
{
    protected static ?string $model = VitalSign::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static ?string $modelLabel = 'علائم حیاتی';

    protected static ?string $pluralModelLabel = 'علائم حیاتی';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('نوبت مرتبط')->schema([
                Select::make('appointment_id')
                    ->label('نوبت')
                    ->options(fn () => Appointment::query()
                        ->whereIn('status', AppointmentStatus::blocking())
                        ->whereDate('appointment_date', '>=', today()->subDay())
                        ->with(['patientProfile.user', 'doctorProfile.user'])
                        ->orderBy('appointment_date')
                        ->orderBy('start_time')
                        ->limit(200)
                        ->get()
                        ->mapWithKeys(fn (Appointment $a) => [
                            $a->id => sprintf(
                                '%s — %s %s (دکتر %s)',
                                $a->patientProfile?->user?->name ?? $a->guest_name ?? 'مهمان',
                                Jalali::date($a->appointment_date),
                                substr((string) $a->start_time, 0, 5),
                                $a->doctorProfile?->user?->name ?? '—',
                            ),
                        ])
                        ->all())
                    ->searchable()
                    ->required()
                    ->native(false)
                    ->columnSpanFull(),
            ]),

            Section::make('اندازه‌گیری‌ها')->schema([
                TextInput::make('blood_pressure')
                    ->label('فشار خون')
                    ->placeholder('120/80')
                    ->maxLength(20),

                TextInput::make('temperature')
                    ->label('دمای بدن (سلسیوس)')
                    ->numeric()
                    ->minValue(30)
                    ->maxValue(45)
                    ->step(0.1),

                TextInput::make('weight')
                    ->label('وزن (کیلوگرم)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(400)
                    ->step(0.01),

                TextInput::make('blood_sugar')
                    ->label('قند خون (mg/dL)')
                    ->numeric()
                    ->minValue(20)
                    ->maxValue(900),

                Textarea::make('notes')
                    ->label('یادداشت پرستار')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('appointment.patientProfile.user.name')
                    ->label('بیمار')->searchable()->placeholder('مهمان'),
                TextColumn::make('appointment.appointment_date')->label('تاریخ نوبت')
                    ->formatStateUsing(fn ($state) => Jalali::date($state) ?? '—')
                    ->sortable(),
                TextColumn::make('blood_pressure')->label('فشار خون')->placeholder('—'),
                TextColumn::make('temperature')->label('دما')->placeholder('—'),
                TextColumn::make('weight')->label('وزن')->placeholder('—'),
                TextColumn::make('blood_sugar')->label('قند خون')->placeholder('—'),
                TextColumn::make('recordedBy.name')->label('ثبت‌کننده')->toggleable(),
                TextColumn::make('created_at')->label('زمان ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state))
                    ->sortable(),
            ])
            ->filters([
                Filter::make('today')
                    ->label('ثبت‌شده امروز')
                    ->query(fn (Builder $query) => $query->whereDate('created_at', today())),
                Filter::make('mine')
                    ->label('ثبت‌شده توسط من')
                    ->query(fn (Builder $query) => $query->where('recorded_by', auth()->id())),
            ])
            ->recordActions([
                Actions\EditAction::make(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['appointment.patientProfile.user', 'recordedBy']);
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
            'index' => Pages\ManageVitalSigns::route('/'),
        ];
    }
}
