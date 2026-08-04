<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * لایه امنیتی سمت سرور: اگر کاربرِ واردشده مدیر نباشد،
     * مقدار role به حالت قبلی رکورد بازگردانده می‌شود تا
     * امکان جعل آن از طریق ارسال دستی فرم وجود نداشته باشد.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! auth()->user()?->isAdmin()) {
            $data['role'] = $this->record->role->value;
        }

        return $data;
    }
}
