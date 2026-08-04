<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Appointment;
use App\Models\MedicalDocument;
use App\Models\PatientProfile;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

/**
 * پرونده‌ی پزشکی و نسخه‌ها هر دو رکورد MedicalDocument هستند (نسخه = type: prescription)،
 * بنابراین هر دو با همین Policy کنترل می‌شوند.
 */
class MedicalDocumentPolicy
{
    use ChecksPermissions;

    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, Permission::MedicalRecordsView);
    }

    public function view(User $user, MedicalDocument $document): bool
    {
        return $this->allows($user, Permission::MedicalRecordsView) && $this->owns($user, $document);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, Permission::MedicalRecordsCreate);
    }

    public function update(User $user, MedicalDocument $document): bool
    {
        return $this->allows($user, Permission::MedicalRecordsUpdate) && $this->owns($user, $document);
    }

    public function delete(User $user, MedicalDocument $document): bool
    {
        // حذف مدرک پزشکی فقط در اختیار مدیر است (before از آن عبور می‌کند).
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    /**
     * تشخیص مالکیت از روی رکورد مرجع (نوبت یا پروفایل بیمار).
     */
    private function owns(User $user, MedicalDocument $document): bool
    {
        if ($user->isPatient()) {
            return $this->patientProfileIdOf($document) === $user->patientProfileId();
        }

        if ($user->isDoctor()) {
            return $this->doctorProfileIdOf($document) === $user->doctorProfileId();
        }

        return $user->isStaff();
    }

    private function patientProfileIdOf(MedicalDocument $document): ?int
    {
        $owner = $document->documentable;

        return match (true) {
            $owner instanceof Appointment => $owner->patient_profile_id,
            $owner instanceof PatientProfile => $owner->getKey(),
            default => null,
        };
    }

    private function doctorProfileIdOf(MedicalDocument $document): ?int
    {
        $owner = $document->documentable;

        return $owner instanceof Appointment ? $owner->doctor_profile_id : null;
    }
}
