<?php

namespace App\Filament\Concerns;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * تنظیمات مشترک همه‌ی پنل‌های کلینیک (رنگ، فونت، تم، میدلورها و اسکریپت تقویم شمسی).
 *
 * هر پنل فقط id/path/منابع خودش را اضافه می‌کند تا ظاهر و رفتار پایه در یک
 * نقطه نگهداری شود. تم مشترک است چون theme.css همه‌ی resources/views/filament
 * را اسکن می‌کند و به پنل خاصی وابسته نیست.
 */
trait ClinicPanel
{
    protected function basePanel(Panel $panel, string $id): Panel
    {
        return $panel
            ->id($id)
            ->path($id)
            ->login()
            ->colors([
                'primary' => Color::hex('#1E4A7A'),
                'secondary' => Color::hex('#2C9A8F'),
                'success' => Color::hex('#38A169'),
                'warning' => Color::hex('#FF8C42'),
                'danger' => Color::hex('#E53E3E'),
            ])
            ->font('Vazirmatn')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            // اسکریپت تقویم شمسی برای فیلد JalaliDatePicker — قبل از Alpine (در HEAD) بارگذاری می‌شود.
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn (): string => '<script src="'.asset('js/jalali-date-picker.js').'"></script>',
            );
    }

    /**
     * کشف منابع/صفحات/ویجت‌های یک پنل از دایرکتوری مخصوص خودش.
     * جداسازی دایرکتوری‌ها تضمین می‌کند منابع یک پنل به پنل دیگر درز نکند.
     */
    protected function discoverPanel(Panel $panel, string $directory): Panel
    {
        $namespace = 'App\\Filament\\'.$directory;

        return $panel
            ->discoverResources(in: app_path("Filament/{$directory}/Resources"), for: $namespace.'\\Resources')
            ->discoverPages(in: app_path("Filament/{$directory}/Pages"), for: $namespace.'\\Pages')
            ->discoverWidgets(in: app_path("Filament/{$directory}/Widgets"), for: $namespace.'\\Widgets');
    }
}
