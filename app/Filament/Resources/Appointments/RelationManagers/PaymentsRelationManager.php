<?php

namespace App\Filament\Resources\Appointments\RelationManagers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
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
            TextColumn::make('amount')->label('مبلغ')
                ->formatStateUsing(fn ($s) => number_format($s) . ' ریال'),
            TextColumn::make('method')->label('روش')->formatStateUsing(fn ($s) => $s->label())->badge(),
            TextColumn::make('status')->label('وضعیت')->formatStateUsing(fn ($s) => $s->label())->badge(),
            TextColumn::make('paid_at')->label('تاریخ پرداخت')->dateTime(),
        ])->headerActions([Actions\CreateAction::make()])
          ->recordActions([Actions\EditAction::make(), Actions\DeleteAction::make()]);
    }
}
