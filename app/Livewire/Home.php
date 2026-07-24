<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\Specialty;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'کلینیک سلامت'])]
class Home extends Component
{
    // فیلدهای نوار جستجوی Hero
    public string $search = '';
    public ?int $specialty = null;

    /**
     * هدایت کاربر به صفحه‌ی لیست پزشکان با فیلترهای انتخاب‌شده.
     * منطق جستجو در DoctorList اجرا می‌شود (همان #[Url] های موجود).
     */
    public function searchDoctors(): void
    {
        $this->redirectRoute('doctors.index', [
            'search'    => $this->search,
            'specialty' => $this->specialty,
        ], navigate: true);
    }

    public function render()
    {
        $specialties = Specialty::all();
        $topDoctors  = DoctorProfile::active()->with(['user', 'specialty'])
            ->orderByDesc('average_rating')->limit(6)->get();

        // آمار سریع برای کارت‌های Hero (count‌های سبک)
        $stats = [
            'doctors'      => DoctorProfile::where('is_active', true)->count(),
            'patients'     => PatientProfile::count(),
            'appointments' => Appointment::whereDate('appointment_date', '>=', today())->count(),
            'specialties'  => Specialty::count(),
        ];

        // سوالات متداول پیش‌نمایش در صفحه‌ی اصلی
        $faqs = [
            ['چگونه نوبت رزرو کنم؟', 'کافی است پزشک موردنظر را انتخاب و از تقویم، زمان خالی را رزرو کنید.'],
            ['آیا امکان لغو نوبت وجود دارد؟', 'بله، تا ۲۴ ساعت پیش از زمان نوبت می‌توانید آن را لغو یا جابه‌جا کنید.'],
            ['پرداخت آنلاین امن است؟', 'تمام پرداخت‌ها از درگاه‌های معتبر بانکی و رمزنگاری‌شده انجام می‌شود.'],
        ];

        return view('livewire.home', compact('specialties', 'topDoctors', 'stats', 'faqs'));
    }
}
