<?php

namespace App\Filament\Admin\Resources\Appointments\RelationManagers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'پرداخت‌ها';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('amount')->label('مبلغ (ریال)')->numeric()->required(),
            Select::make('method')->label('روش')
                ->options(collect(PaymentMethod::cases())->mapWithKeys(fn ($m) => [$m->value => $m->label()]))
                ->required(),
            Select::make('status')->label('وضعیت')
                ->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()]))
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('amount')
                ->label('مبلغ')
                ->formatStateUsing(fn ($state) => number_format((int) $state).' ریال')
                ->badge(),
            TextColumn::make('method')
                ->label('روش')
                ->formatStateUsing(fn ($state) => $state?->label())
                ->badge(),

            TextColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(fn ($state) => $state?->label())
                ->badge(),
            TextColumn::make('paid_at')
                ->label('تاریخ پرداخت')
                // ✅ نمایش شمسی به‌جای میلادی
                ->formatStateUsing(fn ($state) => $state ? Jalali::dateTime($state) : '—'),
        ])->headerActions([Actions\CreateAction::make()])
            ->recordActions([Actions\EditAction::make(), Actions\DeleteAction::make()]);
    }
}
