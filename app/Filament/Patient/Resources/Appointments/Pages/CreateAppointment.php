<?php

namespace App\Filament\Patient\Resources\Appointments\Pages;

use App\Enums\AppointmentStatus;
use App\Filament\Patient\Resources\Appointments\AppointmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointment extends CreateRecord
{
    protected static string $resource = AppointmentResource::class;

    protected static ?string $title = 'رزرو نوبت';

    /**
     * بیمار و وضعیت نوبت هرگز از فرم خوانده نمی‌شوند؛ سرور آن‌ها را تعیین
     * می‌کند تا بیمار نتواند برای فرد دیگری نوبت بگیرد یا نوبت را تأییدشده ثبت کند.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['patient_profile_id'] = auth()->user()?->patientProfileId();
        $data['status'] = AppointmentStatus::Pending->value;
        $data['discount_amount'] = 0;

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
