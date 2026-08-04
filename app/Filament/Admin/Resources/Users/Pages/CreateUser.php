<?php

namespace App\Filament\Admin\Resources\Users\Pages;

use App\Enums\Role;
use App\Filament\Admin\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * لایه امنیتی سمت سرور: اگر کاربرِ واردشده مدیر نباشد،
     * امکان جعل فیلد role از طریق ارسال دستی فرم وجود ندارد —
     * نقش پیش‌فرض «بیمار» ثبت می‌شود.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! auth()->user()?->isAdmin()) {
            $data['role'] = Role::Patient->value;
        }

        return $data;
    }
}
