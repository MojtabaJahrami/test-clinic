<?php

namespace App\Enums;

/**
 * تنها مرجع تعریف دسترسی‌های سیستم.
 *
 * نام‌گذاری به‌صورت dot-notation است (مثل appointments.view) و در جدول
 * permissions اسپتی با گارد web ذخیره می‌شود. نقش‌ها در forRole() تعریف
 * شده‌اند تا نگاشت نقش↔دسترسی در یک نقطه قابل بازبینی باشد.
 */
enum Permission: string
{
    case AppointmentsView = 'appointments.view';
    case AppointmentsCreate = 'appointments.create';
    case AppointmentsUpdate = 'appointments.update';
    case AppointmentsDelete = 'appointments.delete';

    case PatientsView = 'patients.view';
    case PatientsCreate = 'patients.create';
    case PatientsUpdate = 'patients.update';

    case MedicalRecordsView = 'medical_records.view';
    case MedicalRecordsCreate = 'medical_records.create';
    case MedicalRecordsUpdate = 'medical_records.update';

    case VitalSignsManage = 'vital_signs.manage';

    case ReportsView = 'reports.view';

    case UsersManage = 'users.manage';
    case SettingsManage = 'settings.manage';

    public function label(): string
    {
        return match ($this) {
            self::AppointmentsView => 'مشاهده نوبت‌ها',
            self::AppointmentsCreate => 'ایجاد نوبت',
            self::AppointmentsUpdate => 'ویرایش نوبت',
            self::AppointmentsDelete => 'حذف نوبت',
            self::PatientsView => 'مشاهده بیماران',
            self::PatientsCreate => 'ثبت بیمار',
            self::PatientsUpdate => 'ویرایش بیمار',
            self::MedicalRecordsView => 'مشاهده پرونده پزشکی',
            self::MedicalRecordsCreate => 'ایجاد پرونده پزشکی',
            self::MedicalRecordsUpdate => 'ویرایش پرونده پزشکی',
            self::VitalSignsManage => 'ثبت علائم حیاتی',
            self::ReportsView => 'مشاهده گزارش‌ها',
            self::UsersManage => 'مدیریت کاربران و نقش‌ها',
            self::SettingsManage => 'تنظیمات سیستم',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $p) => $p->value, self::cases());
    }

    /**
     * دسترسی‌های هر نقش.
     *
     * @return array<int, string>
     */
    public static function forRole(Role $role): array
    {
        $permissions = match ($role) {
            // مدیر همه‌ی دسترسی‌ها را دارد.
            Role::Admin => self::cases(),

            Role::Secretary => [
                self::AppointmentsView,
                self::AppointmentsCreate,
                self::AppointmentsUpdate,
                self::PatientsView,
                self::PatientsCreate,
                self::PatientsUpdate,
            ],

            Role::Nurse => [
                self::AppointmentsView,
                self::PatientsView,
                self::PatientsUpdate,
                self::MedicalRecordsView,
                self::MedicalRecordsCreate,
                self::MedicalRecordsUpdate,
                self::VitalSignsManage,
            ],

            Role::Doctor => [
                self::AppointmentsView,
                self::AppointmentsUpdate,
                self::PatientsView,
                self::MedicalRecordsView,
                self::MedicalRecordsCreate,
                self::MedicalRecordsUpdate,
                self::VitalSignsManage,
                self::ReportsView,
            ],

            // بیمار فقط داده‌های خودش را می‌بیند؛ محدودسازی سطر در Policyها انجام می‌شود.
            Role::Patient => [
                self::AppointmentsView,
                self::AppointmentsCreate,
                self::MedicalRecordsView,
            ],
        };

        return array_map(fn (self $p) => $p->value, $permissions);
    }
}
