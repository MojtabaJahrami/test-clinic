<?php

namespace App\Filament\Doctor\Resources\Prescriptions;

use App\Enums\DocumentType;
use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\MedicalDocument;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * نسخه‌ها = اسناد پزشکی با type=prescription. نوع سند در فرم ثابت (Hidden) است.
 */
class PrescriptionResource extends Resource
{
    use MedicalDocumentSchema;
    use ScopesToDoctor;

    protected static ?string $model = MedicalDocument::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $modelLabel = 'نسخه';

    protected static ?string $pluralModelLabel = 'نسخه‌ها';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بیمار')->schema(static::patientTargetComponents(fn () => static::doctorPatientOptions())),
            Section::make('اطلاعات نسخه')
                ->schema(static::documentFormComponents(DocumentType::Prescription))
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            // ستون «نوع» حذف می‌شود؛ همه‌ی رکوردها نسخه هستند.
            ->columns(static::documentColumns(withType: false))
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
                ->where('type', DocumentType::Prescription->value)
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
            'index' => Pages\ManagePrescriptions::route('/'),
        ];
    }
}
