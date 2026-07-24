<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Review;
use App\Models\WaitingList;
use App\Observers\AppointmentObserver;
use App\Observers\ReviewObserver;
use App\Observers\WaitingListObserver;
use App\Policies\AppointmentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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

        // RTL برای Filament
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            \Filament\View\PanelsRenderHook::HEAD_START,
            fn () => '<style>[dir="rtl"] .fi-sidebar { direction: rtl; }</style>',
        );
    }
}
