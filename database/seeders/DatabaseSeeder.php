<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\DocumentType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicalDocument;
use App\Models\PatientProfile;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use App\Support\Jalali;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic demo data.
     *
     * Creates: 1 admin + 1 secretary + 1 nurse + 5 doctors + 8 patients,
     * 6 specialties, weekly schedules, reviews, and ~15 upcoming/past appointments.
     */
    public function run(): void
    {
        $this->command->info('🌱 شروع seeding کلینیک سلامت...');

        // ───────────────────────── 0. نقش‌ها و دسترسی‌ها ─────────────────────────
        // باید پیش از ساخت کاربران اجرا شود تا UserObserver بتواند نقش را اختصاص دهد.
        $this->call(RolePermissionSeeder::class);

        // ───────────────────────── 1. تخصص‌ها ─────────────────────────
        $specialties = $this->seedSpecialties();

        // ───────────────────────── 2. کاربران پایه ─────────────────────────
        $admin = $this->createUser('مدیر کلینیک', 'admin', '09120000000', 'admin@clinic.test', Role::Admin);
        $this->createUser('منشی کلینیک', 'secretary', '09120000001', 'secretary@clinic.test', Role::Secretary);
        $this->createUser('پرستار کلینیک', 'nurse', '09120000002', 'nurse@clinic.test', Role::Nurse);

        // ───────────────────────── 3. پزشکان ─────────────────────────
        $doctors = $this->seedDoctors($specialties);

        // ───────────────────────── 4. بیماران ─────────────────────────
        $patients = $this->seedPatients();

        // ───────────────────────── 5. برنامه‌های هفتگی پزشکان ─────────────────────────
        $this->seedSchedules($doctors);

        // ───────────────────────── 6. نوبت‌ها و پرداخت‌ها ─────────────────────────
        $this->seedAppointments($doctors, $patients, $admin->id);

        // ───────────────────────── 7. نظرات بیماران ─────────────────────────
        $this->seedReviews($doctors, $patients);

        // ───────────────────────── 8. مدارک پزشکی و نسخه‌ها ─────────────────────────
        $this->seedMedicalDocuments($admin->id);

        $this->command->info('✅ seeding کامل شد!');
        $this->command->warn('   🔑 ورود ادمین: admin@clinic.test / password');
    }

    /**
     * Create the six core medical specialties (Persian names).
     *
     * @return array<string, Specialty> keyed by slug
     */
    private function seedSpecialties(): array
    {
        $rows = [
            ['name' => 'قلب و عروق',   'icon' => 'heart-pulse',   'description' => 'متخصصان بیماری‌های قلب، عروق و فشار خون'],
            ['name' => 'اکلینیکی',     'icon' => 'stethoscope',   'description' => 'متخصصان بیماری‌های داخلی و گوارش'],
            ['name' => 'ارتوپدی',      'icon' => 'bone',          'description' => 'متخصصان استخوان، مفاصل و آسیب‌های ورزشی'],
            ['name' => 'کودکان',       'icon' => 'baby',          'description' => 'متخصصان بیماری‌های کودکان و نوزادان'],
            ['name' => 'چشم پزشکی',    'icon' => 'eye',           'description' => 'متخصصان بیماری‌های چشم و بینایی'],
            ['name' => 'پوست و مو',    'icon' => 'hand',          'description' => 'متخصصان بیماری‌های پوست، مو و ناخن'],
        ];

        $map = [];
        foreach ($rows as $row) {
            $specialty = Specialty::create($row);
            $map[$specialty->slug] = $specialty;
        }

        $this->command->info('   ✓ '.count($map).' تخصص ایجاد شد');

        return $map;
    }

    /**
     * Create 5 doctors (each with a user + doctor_profile) tied to specialties.
     *
     * @param  array<string, Specialty>  $specialties
     * @return array<int, DoctorProfile>
     */
    private function seedDoctors(array $specialties): array
    {
        $rows = [
            ['دکتر سارا محمدی',    'قلب و عروق', '1234568', 250000, 'متخصص قلب و عروق با بیش از ۱۰ سال تجربه در درمان بیماری‌های قلبی و فشار خون. فارغ‌التحصیل دانشگاه علوم پزشکی تهران.'],
            ['دکتر علی رضایی',     'اکلینیکی',   '2234568', 200000, 'متخصص داخلی و گوارش، پشیبان درمان بیماری‌های دستگاه گوارش و کبد.'],
            ['دکتر مریم حسینی',    'ارتوپدی',    '3234568', 300000, 'فلوشیپ ارتوپدی و آسیب‌های ورزشی، عضو انجمن ارتوپدی آمریکا.'],
            ['دکتر حسین کریمی',    'کودکان',     '4234568', 220000, 'متخصص بیماری‌های کودکان و نوزادان با تخصص ویژه در آلرژی و آسم کودکان.'],
            ['دکتر زهرا اکبری',    'چشم پزشکی',  '5234568', 280000, 'متخصص چشم پزشکی و جراحی انکساریک (لیزیک و سیلک).'],
        ];

        $doctors = [];
        $mobile = 9120000010;
        foreach ($rows as $i => $row) {
            [$name, $specialtyName, $license, $fee, $bio] = $row;

            $specialty = collect($specialties)->first(fn ($s) => $s->name === $specialtyName);

            $user = $this->createUser($name, 'doctor', '09'.($mobile + $i), "doctor{$i}@clinic.test", Role::Doctor);

            $doctors[] = DoctorProfile::create([
                'user_id' => $user->id,
                'specialty_id' => $specialty->id,
                'medical_license_number' => $license,
                'visit_fee' => $fee,
                'bio' => $bio,
                'average_rating' => 0,
                'reviews_count' => 0,
                'is_active' => true,
            ]);
        }

        $this->command->info('   ✓ '.count($doctors).' پزشک ایجاد شد');

        return $doctors;
    }

    /**
     * Create 8 patients (each with a user + patient_profile).
     *
     * @return array<int, PatientProfile>
     */
    private function seedPatients(): array
    {
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        $insurances = ['تامین اجتماعی', 'بیمه سلامت ایران', 'نیروهای مسلح', 'آزاد'];

        $names = [
            'محمد رحیمی', 'فاطمه نوری', 'رضا قاسمی', 'زهرا موسوی',
            'امیر کاظمی', 'نگار صادقی', 'بهرام شریفی', 'الهام یوسفی',
        ];

        $patients = [];
        $mobile = 9130000010;
        foreach ($names as $i => $name) {
            $user = $this->createUser($name, 'patient', '09'.($mobile + $i), "patient{$i}@clinic.test", Role::Patient);

            $patients[] = PatientProfile::create([
                'user_id' => $user->id,
                'birth_date' => now()->subYears(rand(18, 70))->subDays(rand(0, 365)),
                'blood_group' => $bloodGroups[array_rand($bloodGroups)],
                'insurance_type' => $insurances[array_rand($insurances)],
                'medical_history' => 'بدون سابقه بیماری خاص.',
            ]);
        }

        $this->command->info('   ✓ '.count($patients).' بیمار ایجاد شد');

        return $patients;
    }

    /**
     * Create weekly schedules (Sat–Thu, mornings + evenings) for each doctor.
     *
     * @param  array<int, DoctorProfile>  $doctors
     */
    private function seedSchedules(array $doctors): void
    {
        // روزهای کاری: شنبه (0) تا چهارشنبه (4) + پنج‌شنبه صبح (5) — جمعه تعطیل
        $workingDays = [0, 1, 2, 3, 4, 5];

        foreach ($doctors as $doctor) {
            foreach ($workingDays as $day) {
                // شیفت صبح
                Schedule::create([
                    'doctor_profile_id' => $doctor->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '13:00:00',
                    'slot_duration' => 15,
                    'is_active' => true,
                ]);

                // شیفت عصر (به جز پنج‌شنبه)
                if ($day !== 5) {
                    Schedule::create([
                        'doctor_profile_id' => $doctor->id,
                        'day_of_week' => $day,
                        'start_time' => '16:00:00',
                        'end_time' => '20:00:00',
                        'slot_duration' => 15,
                        'is_active' => true,
                    ]);
                }
            }
        }

        $this->command->info('   ✓ برنامه‌های هفتگی پزشکان ایجاد شد');
    }

    /**
     * Create a mix of confirmed upcoming + completed past appointments with payments.
     *
     * @param  array<int, DoctorProfile>  $doctors
     * @param  array<int, PatientProfile>  $patients
     */
    private function seedAppointments(array $doctors, array $patients, int $recordedBy): void
    {
        $statuses = AppointmentStatus::cases();
        $counter = 0;

        // 8 نوبت آینده (در ۱۰ روز آینده)
        for ($i = 0; $i < 8; $i++) {
            $doctor = $doctors[array_rand($doctors)];
            $patient = $patients[array_rand($patients)];
            $date = now()->addDays(rand(1, 10));
            $start = sprintf('%02d:00:00', rand(9, 19));
            $startC = Carbon::parse($date->format('Y-m-d').' '.$start);
            $end = $startC->copy()->addMinutes(15)->format('H:i:s');

            $appointment = Appointment::create([
                'doctor_profile_id' => $doctor->id,
                'patient_profile_id' => $patient->id,
                'appointment_date' => $date,
                'start_time' => $start,
                'end_time' => $end,
                'status' => AppointmentStatus::Confirmed,
                'notes' => 'ویزیت معمول',
                'discount_amount' => 0,
            ]);

            Payment::create([
                'appointment_id' => $appointment->id,
                'amount' => $doctor->visit_fee,
                'method' => PaymentMethod::Cash,
                'status' => PaymentStatus::Pending,
                'recorded_by' => $recordedBy,
            ]);
            $counter++;
        }

        // 7 نوبت گذشته کامل شده (برای داشتن سابقه)
        for ($i = 0; $i < 7; $i++) {
            $doctor = $doctors[array_rand($doctors)];
            $patient = $patients[array_rand($patients)];
            $date = now()->subDays(rand(1, 30));
            $start = sprintf('%02d:00:00', rand(9, 19));
            $startC = Carbon::parse($date->format('Y-m-d').' '.$start);
            $end = $startC->copy()->addMinutes(15)->format('H:i:s');

            $appointment = Appointment::create([
                'doctor_profile_id' => $doctor->id,
                'patient_profile_id' => $patient->id,
                'appointment_date' => $date,
                'start_time' => $start,
                'end_time' => $end,
                'status' => AppointmentStatus::Completed,
                'medical_notes' => 'بیمار بدون مشکل خاص مرخص شد. نسخه دارویی تجویز شد.',
                'discount_amount' => 0,
            ]);

            Payment::create([
                'appointment_id' => $appointment->id,
                'amount' => $doctor->visit_fee,
                'method' => PaymentMethod::Cash,
                'status' => PaymentStatus::Paid,
                'recorded_by' => $recordedBy,
            ]);
            $counter++;
        }

        $this->command->info("   ✓ {$counter} نوبت (همراه با پرداخت) ایجاد شد");
    }

    /**
     * Create approved patient reviews for doctors and recalculate ratings.
     *
     * @param  array<int, DoctorProfile>  $doctors
     * @param  array<int, PatientProfile>  $patients
     */
    private function seedReviews(array $doctors, array $patients): void
    {
        $comments = [
            'بسیار پزشک خوب و خوش‌برخوردی بود. تشکر می‌کنم.',
            'تجربه بسیار خوبی داشتم. توضیحات کامل و دقیق.',
            'صبور و حرفه‌ای. حتماً دوباره مراجعه می‌کنم.',
            'منتظری کمی طولانی بود ولی ویزیت عالی بود.',
            'بهترین متخصصی که تا حالا رفتم. ممنونم.',
        ];

        $count = 0;
        foreach ($doctors as $doctor) {
            // ۲ تا ۴ نظر برای هر پزشک
            $reviewCount = rand(2, 4);
            $reviewers = array_rand($patients, $reviewCount);
            $reviewers = is_array($reviewers) ? $reviewers : [$reviewers];

            foreach ($reviewers as $idx) {
                $appointment = Appointment::create([
                    'doctor_profile_id' => $doctor->id,
                    'patient_profile_id' => $patients[$idx]->id,
                    'appointment_date' => now()->subDays(rand(35, 90)),
                    'start_time' => '10:00:00',
                    'end_time' => '10:15:00',
                    'status' => AppointmentStatus::Completed,
                ]);

                Review::create([
                    'doctor_profile_id' => $doctor->id,
                    'patient_profile_id' => $patients[$idx]->id,
                    'appointment_id' => $appointment->id,
                    'rating' => rand(4, 5),
                    'comment' => $comments[array_rand($comments)],
                    'is_approved' => true,
                    'approved_at' => now(),
                ]);
                $count++;
            }

            // محاسبه مجدد میانگین امتیاز
            $doctor->recalculateRating();
        }

        $this->command->info("   ✓ {$count} نظر تأییدشده ایجاد شد");
    }

    /**
     * Create a single user with sensible defaults for the given role.
     */
    private function createUser(
        string $name,
        string $prefix,
        string $mobile,
        string $email,
        Role $role,
    ): User {
        $user = User::create([
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'is_active' => true,
        ]);

        // UserObserver این کار را هم انجام می‌دهد؛ اینجا صریح می‌نویسیم تا اگر
        // Observer غیرفعال شد، seeder همچنان نقش‌ها را درست بسازد.
        $user->syncRoles([$role->value]);

        return $user;
    }

    /**
     * Attach prescriptions and lab documents to completed appointments so the
     * doctor/patient panels have medical records to display.
     */
    private function seedMedicalDocuments(int $uploadedBy): void
    {
        $completed = Appointment::query()
            ->where('status', AppointmentStatus::Completed)
            ->whereNotNull('patient_profile_id')
            ->get();

        $count = 0;
        foreach ($completed as $appointment) {
            MedicalDocument::create([
                'documentable_type' => Appointment::class,
                'documentable_id' => $appointment->id,
                'uploaded_by' => $uploadedBy,
                'title' => 'نسخه ویزیت '.Jalali::date($appointment->appointment_date),
                'description' => 'استامینوفن ۵۰۰ — هر ۸ ساعت، ۳ روز',
                'type' => DocumentType::Prescription,
            ]);
            $count++;

            // برای بخشی از نوبت‌ها یک برگه آزمایش هم ثبت می‌کنیم.
            if ($appointment->id % 3 === 0) {
                MedicalDocument::create([
                    'documentable_type' => Appointment::class,
                    'documentable_id' => $appointment->id,
                    'uploaded_by' => $uploadedBy,
                    'title' => 'آزمایش خون (CBC)',
                    'description' => 'نتایج در محدوده نرمال',
                    'type' => DocumentType::Lab,
                ]);
                $count++;
            }
        }

        $this->command->info("   ✓ {$count} مدرک پزشکی (نسخه/آزمایش) ایجاد شد");
    }
}
