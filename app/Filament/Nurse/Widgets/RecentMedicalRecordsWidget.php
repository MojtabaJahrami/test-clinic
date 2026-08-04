<?php

namespace App\Filament\Nurse\Widgets;

use App\Enums\DocumentType;
use App\Models\MedicalDocument;
use App\Support\Jalali;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentMedicalRecordsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('آخرین اسناد پزشکی ثبت‌شده')
            ->query(
                MedicalDocument::query()
                    ->with(['uploadedBy', 'documentable'])
                    ->latest('id')
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('title')->label('عنوان')->limit(40)->searchable(),
                TextColumn::make('type')->label('نوع')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => match ($state) {
                        DocumentType::Lab => 'warning',
                        DocumentType::Imaging => 'info',
                        DocumentType::Letter => 'success',
                        DocumentType::Prescription => 'primary',
                        default => 'gray',
                    }),
                TextColumn::make('uploadedBy.name')->label('ثبت‌کننده'),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ]);
    }
}
