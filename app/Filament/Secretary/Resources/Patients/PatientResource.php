<?php

namespace App\Filament\Secretary\Resources\Patients;

use App\Filament\Forms\Components\JalaliDatePicker;
use App\Models\PatientProfile;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * پذیرش و ثبت بیمار توسط منشی — همراه با ساخت حساب کاربری بیمار،
 * تا بیمار بتواند در پرتال /patient وارد شود.
 */
class PatientResource extends Resource
{
    protected static ?string $model = PatientProfile::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'بیمار';

    protected static ?string $pluralModelLabel = 'بیماران';

    protected static ?int $navigationSort = 2;

    public static function getGloballySearchableAttributes(): array
    {
        return ['user.name', 'user.mobile', 'user.national_code'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات هویتی')->columns(2)->schema([
                TextInput::make('user.name')->label('نام و نام خانوادگی')
                    ->required()->maxLength(150),
                TextInput::make('user.mobile')->label('موبایل')
                    ->required()->tel()
                    ->regex('/^09\d{9}$/')
                    ->helperText('نمونه: 09121234567'),
                TextInput::make('user.national_code')->label('کد ملی')
                    ->maxLength(10),
                TextInput::make('user.email')->label('ایمیل')->email(),
                TextInput::make('user.password')->label('رمز عبور اولیه پرتال')
                    ->password()->revealable()->minLength(8)
                    ->required(fn (string $operation) => $operation === 'create')
                    ->helperText('برای ورود بیمار به پرتال /patient — در ویرایش، خالی گذاشتن رمز را تغییر نمی‌دهد.'),
            ]),

            Section::make('پرونده بیمار')->columns(2)->schema([
                JalaliDatePicker::make('birth_date')->label('تاریخ تولد')->allowPastDates(),
                TextInput::make('blood_group')->label('گروه خونی'),
                TextInput::make('insurance_type')->label('نوع بیمه'),
                Textarea::make('medical_history')->label('سابقه پزشکی')->columnSpanFull()->rows(4),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')->label('نام')->searchable()->sortable(),
                TextColumn::make('user.mobile')->label('موبایل')->searchable(),
                TextColumn::make('user.national_code')->label('کد ملی')->searchable(),
                TextColumn::make('insurance_type')->label('بیمه'),
                TextColumn::make('appointments_count')->counts('appointments')->label('تعداد نوبت'),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))->sortable(),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, PatientProfile $record): array {
                        $data['user'] = [
                            'name' => $record->user?->name,
                            'mobile' => $record->user?->mobile,
                            'national_code' => $record->user?->national_code,
                            'email' => $record->user?->email,
                            'password' => null,
                        ];

                        return $data;
                    })
                    // کاربر و پرونده در یک تراکنش با هم به‌روزرسانی می‌شوند؛
                    // فیلدهای خالی (مثل رمز) نادیده گرفته می‌شوند.
                    ->using(fn (PatientProfile $record, array $data): PatientProfile => DB::transaction(function () use ($record, $data): PatientProfile {
                        $userData = $data['user'] ?? [];
                        unset($data['user']);

                        $record->user?->update(array_filter([
                            'name' => $userData['name'] ?? null,
                            'mobile' => $userData['mobile'] ?? null,
                            'national_code' => $userData['national_code'] ?? null,
                            'email' => $userData['email'] ?? null,
                            'password' => $userData['password'] ?? null,
                        ], fn ($value) => filled($value)));

                        $record->update($data);

                        return $record;
                    })),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePatients::route('/'),
        ];
    }
}
