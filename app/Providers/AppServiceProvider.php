<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\MedicalDocument;
use App\Models\PatientProfile;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\User;
use App\Models\VitalSign;
use App\Models\WaitingList;
use App\Observers\AppointmentObserver;
use App\Observers\ReviewObserver;
use App\Observers\UserObserver;
use App\Observers\WaitingListObserver;
use App\Policies\ActivityPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\DoctorProfilePolicy;
use App\Policies\MedicalDocumentPolicy;
use App\Policies\PatientProfilePolicy;
use App\Policies\SchedulePolicy;
use App\Policies\UserPolicy;
use App\Policies\VitalSignPolicy;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ثبت Observerها
        Appointment::observe(AppointmentObserver::class);
        Review::observe(ReviewObserver::class);
        WaitingList::observe(WaitingListObserver::class);
        User::observe(UserObserver::class);

        // ثبت Policyها
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);
        Gate::policy(PatientProfile::class, PatientProfilePolicy::class);
        Gate::policy(DoctorProfile::class, DoctorProfilePolicy::class);
        Gate::policy(MedicalDocument::class, MedicalDocumentPolicy::class);
        Gate::policy(VitalSign::class, VitalSignPolicy::class);
        Gate::policy(Schedule::class, SchedulePolicy::class);

        // لایه دفاعی: حتی اگر فیلد role در فرم غیرفعال باشد، کاربر غیرمدیر
        // نباید بتواند مقدار آن را از طریق ارسال فرم جعل کرده و تغییر دهد.
        Gate::define('changeUserRole', fn (User $user) => $user->isAdmin());

        // RTL برای Filament
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_START,
            fn () => '<style>[dir="rtl"] .fi-sidebar { direction: rtl; }</style>',
        );
    }
}
