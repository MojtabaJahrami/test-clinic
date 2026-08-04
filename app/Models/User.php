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

    /** true برای نقش‌های داخلی کلینیک (همه به‌جز بیمار). */
    public function isStaff(): bool
    {
        return $this->role !== null && $this->role !== Role::Patient;
    }

    /**
     * شناسه پروفایل پزشک — تنها مرجع محدودسازی داده‌های پزشک.
     * برای کاربری که پروفایل ندارد null برمی‌گردد تا کوئری هیچ سطری نیابد.
     */
    public function doctorProfileId(): ?int
    {
        return $this->doctorProfile?->getKey();
    }

    /** شناسه پروفایل بیمار — تنها مرجع محدودسازی داده‌های بیمار. */
    public function patientProfileId(): ?int
    {
        return $this->patientProfile?->getKey();
    }

    /**
     * دسترسی به هر پنل بر اساس نقش. مدیر برای پشتیبانی به همه‌ی پنل‌های
     * کارکنان دسترسی دارد، اما پنل بیمار فقط برای خود بیمار است تا
     * محدودسازی داده‌ی مبتنی بر patient_profile_id معنا داشته باشد.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'admin'     => $this->isAdmin(),
            'secretary' => $this->isSecretary() || $this->isAdmin(),
            'nurse'     => $this->isNurse() || $this->isAdmin(),
            'doctor'    => $this->isDoctor() || $this->isAdmin(),
            'patient'   => $this->isPatient(),
            default     => false,
        };
    }

    /**
     * مسیر پنل پیش‌فرض هر نقش — برای هدایت کاربر پس از ورود.
     */
    public function homePanelPath(): string
    {
        return match ($this->role) {
            Role::Admin     => '/admin',
            Role::Secretary => '/secretary',
            Role::Nurse     => '/nurse',
            Role::Doctor    => '/doctor',
            Role::Patient   => '/patient',
            default         => '/',
        };
    }

    public function routeNotificationForSms(): ?string
    {
        return $this->mobile;
    }
}
