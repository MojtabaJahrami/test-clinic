<?php

namespace App\Filament\Doctor\Resources\MedicalRecords;

use App\Enums\DocumentType;
use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\MedicalDocument;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * پرونده‌های پزشکی بیماران این پزشک (به‌جز نسخه‌ها که منبع جداگانه دارند).
 */
class MedicalRecordResource extends Resource
{
    use MedicalDocumentSchema;
    use ScopesToDoctor;

    protected static ?string $model = MedicalDocument::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $modelLabel = 'پرونده پزشکی';

    protected static ?string $pluralModelLabel = 'پرونده‌های پزشکی';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بیمار')->schema(static::patientTargetComponents(fn () => static::doctorPatientOptions())),
            Section::make('اطلاعات سند')->schema(static::documentFormComponents())->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns(static::documentColumns())
            ->filters([
                SelectFilter::make('type')->label('نوع سند')
                    ->options(DocumentType::options())
                    ->multiple(),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->after(fn (MedicalDocument $record, array $data) => static::attachUploadedFile($record, $data, replace: true)),
                static::downloadAction(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeDocumentsToDoctor(
            parent::getEloquentQuery()
                ->where('type', '!=', DocumentType::Prescription->value)
                ->with(['uploadedBy', 'documentable']),
        );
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
            'index' => Pages\ManageMedicalRecords::route('/'),
        ];
    }
}
