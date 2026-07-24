<?php

namespace App\Filament\Resources\Appointments\RelationManagers;

use App\Enums\DocumentType;
use App\Models\MedicalDocument;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MedicalDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'medicalDocuments';

    protected static ?string $title = 'اسناد پزشکی این نوبت';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات سند')->schema([
                TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(200),

                Select::make('type')
                    ->label('نوع سند')
                    ->options(DocumentType::options())
                    ->default(DocumentType::Other->value)
                    ->required()
                    ->native(false),

                Textarea::make('description')
                    ->label('توضیحات')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),

            Section::make('فایل سند')->schema([
                FileUpload::make('file')
                    ->label('انتخاب فایل')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'image/jpeg',
                        'image/png',
                        'application/dicom',
                    ])
                    ->maxSize(10240) // 10MB
                    ->directory('medical-documents-tmp')
                    ->disk('local')
                    ->visibility('private')
                    // این فیلد در دیتابیس ذخیره نمی‌شود؛ فقط برای دریافت فایل موقت است.
                    ->dehydrated(fn ($state) => filled($state))
                    ->helperText('فرمت‌های مجاز: PDF، JPG، PNG، DICOM — حداکثر ۱۰ مگابایت')
                    ->downloadable()
                    ->previewable(false),
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('عنوان')->searchable()->limit(40),
                TextColumn::make('type')->label('نوع')
                    ->formatStateUsing(fn ($s) => $s?->label())
                    ->badge()
                    ->color(fn ($s) => match ($s) {
                        DocumentType::Lab          => 'warning',
                        DocumentType::Imaging      => 'info',
                        DocumentType::Letter       => 'success',
                        DocumentType::Prescription => 'primary',
                        default                    => 'gray',
                    }),
                TextColumn::make('uploadedBy.name')->label('بارگذارنده')->toggleable(),
                TextColumn::make('has_media')->label('فایل')
                    ->getStateUsing(fn (MedicalDocument $record) => $record->getMedia('files')->isNotEmpty() ? 'دارد' : '—')
                    ->badge()
                    ->color(fn ($state) => $state === 'دارد' ? 'success' : 'gray'),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['uploaded_by'] = auth()->id();
                        return $data;
                    })
                    // پس از ساخت رکورد، فایل موقت را به MediaLibrary منتقل می‌کنیم.
                    ->after(function (MedicalDocument $record, array $data): void {
                        if (! empty($data['file']) && is_string($data['file'])) {
                            $path = Storage::disk('local')->path($data['file']);
                            if (is_file($path)) {
                                $record->addMedia($path)
                                    ->toMediaCollection('files');
                                Storage::disk('local')->delete($data['file']);
                            }
                        }
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->after(function (MedicalDocument $record, array $data): void {
                        if (! empty($data['file']) && is_string($data['file'])) {
                            $record->clearMediaCollection('files');
                            $path = Storage::disk('local')->path($data['file']);
                            if (is_file($path)) {
                                $record->addMedia($path)->toMediaCollection('files');
                                Storage::disk('local')->delete($data['file']);
                            }
                        }
                    }),
                Actions\DeleteAction::make()
                    ->before(function (MedicalDocument $record): void {
                        // پاک‌سازی فایل‌های MediaLibrary پیش از حذف رکورد.
                        $record->clearMediaCollection('files');
                    }),
                // دانلود فایل پیوست شده.
                Actions\Action::make('download')
                    ->label('دانلود')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (MedicalDocument $record) => $record->getMedia('files')->isNotEmpty())
                    ->url(fn (MedicalDocument $record) => $record->getFirstMediaUrl('files'))
                    ->openUrlInNewTab(),
            ]);
    }
}
