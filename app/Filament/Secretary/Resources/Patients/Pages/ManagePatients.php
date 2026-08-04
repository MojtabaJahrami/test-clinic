<?php

namespace App\Filament\Secretary\Resources\Patients\Pages;

use App\Enums\Role;
use App\Filament\Secretary\Resources\Patients\PatientResource;
use App\Models\PatientProfile;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ManagePatients extends ManageRecords
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('ثبت بیمار جدید')
                // ثبت بیمار هم‌زمان حساب کاربری و پرونده را می‌سازد.
                ->using(fn (array $data): Model => DB::transaction(function () use ($data): Model {
                    $userData = $data['user'] ?? [];
                    unset($data['user']);

                    $user = User::create([
                        'name' => $userData['name'],
                        'mobile' => $userData['mobile'],
                        'national_code' => $userData['national_code'] ?? null,
                        'email' => $userData['email'] ?? null,
                        'password' => $userData['password'],
                        'role' => Role::Patient,
                        'is_active' => true,
                    ]);

                    return PatientProfile::create([...$data, 'user_id' => $user->id]);
                })),
        ];
    }
}
