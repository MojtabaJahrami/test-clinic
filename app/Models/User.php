<?php

namespace App\Models;

use App\Enums\Role;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable, HasRoles, HasFactory;

    protected $fillable = [
        'name', 'mobile', 'national_code', 'email',
        'password', 'role', 'avatar_path', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'          => 'hashed',
            'email_verified_at' => 'datetime',
            'role'              => Role::class,
            'is_active'         => 'boolean',
        ];
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function isAdmin(): bool     { return $this->role === Role::Admin; }
    public function isDoctor(): bool    { return $this->role === Role::Doctor; }
    public function isSecretary(): bool { return $this->role === Role::Secretary; }
    public function isNurse(): bool     { return $this->role === Role::Nurse; }
    public function isPatient(): bool   { return $this->role === Role::Patient; }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && $this->role !== Role::Patient;
    }

    public function routeNotificationForSms(): ?string
    {
        return $this->mobile;
    }
}
