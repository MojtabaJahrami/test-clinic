<?php

namespace App\Filament\Resources\Users;

use App\Enums\Role;
use App\Filament\Resources\Users\Pages;
use App\Models\User;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static string|\UnitEnum|null $navigationGroup = 'مدیریت کاربران';

    protected static ?string $modelLabel = 'کاربر';

    protected static ?string $pluralModelLabel = 'کاربران';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'mobile', 'national_code', 'email'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات حساب کاربری')->columns(2)->schema([

                TextInput::make('name')->label('نام و نام خانوادگی')
                    ->required()->maxLength(120)->columnSpan(2),

                TextInput::make('mobile')->label('موبایل')
                    ->tel()->required()->unique(ignoreRecord: true)
                    ->regex('/^09\d{9}$/')->maxLength(11),

                TextInput::make('national_code')->label('کد ملی')
                    ->numeric()->unique(ignoreRecord: true)->maxLength(10),

                TextInput::make('email')->label('ایمیل')
                    ->email()->unique(ignoreRecord: true)->maxLength(150),

                TextInput::make('password')->label('رمز عبور')
                    ->password()->revealable()
                    // هنگام ویرایش رمز اختیاری است؛ هنگام ایجاد اجباری.
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255),

                Select::make('role')->label('نقش')
                    ->options(Role::options())
                    ->required()
                    // ⚠️ تغییر نقش فقط برای مدیر کلینیک باز است؛ برای بقیه غیرفعال.
                    ->disabled(fn (): bool => ! auth()->user()?->isAdmin())
                    ->native(false),

                Toggle::make('is_active')->label('حساب فعال است')
                    ->default(true),

            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('نام')->searchable()->sortable(),
                TextColumn::make('mobile')->label('موبایل')->searchable(),
                TextColumn::make('national_code')->label('کد ملی')->searchable(),
                TextColumn::make('email')->label('ایمیل')->searchable()->toggleable(),
                TextColumn::make('role')->label('نقش')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => match ($state) {
                        Role::Admin     => 'danger',
                        Role::Doctor    => 'success',
                        Role::Secretary => 'warning',
                        Role::Nurse     => 'info',
                        Role::Patient   => 'gray',
                        default         => null,
                    }),
                IconColumn::make('is_active')->label('فعال')->boolean(),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')->label('نقش')->options(Role::options()),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
