<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Review;
use App\Models\User;
use App\Models\WaitingList;
use App\Observers\AppointmentObserver;
use App\Observers\ReviewObserver;
use App\Observers\WaitingListObserver;
use App\Policies\ActivityPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\UserPolicy;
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

        // ثبت Policyها
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);

        // لایه دفاعی: حتی اگر فیلد role در فرم غیرفعال باشد، کاربر غیرمدیر
        // نباید بتواند مقدار آن را از طریق ارسال فرم جعل کرده و تغییر دهد.
        Gate::define('changeUserRole', fn (User $user) => $user->isAdmin());

        // RTL برای Filament
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            \Filament\View\PanelsRenderHook::HEAD_START,
            fn () => '<style>[dir="rtl"] .fi-sidebar { direction: rtl; }</style>',
        );
    }
}
