<?php

namespace App\Providers\Filament;

use App\Models\AppSetting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * AdminPanelProvider
 *
 * يُهيّئ لوحة تحكم Filament لتطبيق "مدير النماذج".
 * يقرأ اسم التطبيق ولوجو ديناميكياً من جدول app_settings.
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // ── قراءة الإعدادات من قاعدة البيانات (مع fallback آمن) ───
        $appName  = $this->getSettingsSafely('app_name', config('app.name', 'مدير النماذج'));
        $logoPath = $this->getSettingsSafely('logo_path');

        $panelBuilder = $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // ── الألوان ──────────────────────────────────────────────
            ->colors([
                'primary' => Color::Emerald,
            ])

            // ── اسم التطبيق (ديناميكي) ───────────────────────────────
            ->brandName('رفاق')

            // ── خط Alexandria من Google Fonts ──────────────────────────────
            ->font('Alexandria', 'https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&display=swap')

            // ── الاكتشاف التلقائي ─────────────────────────────────────
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
            ])
            ->navigationItems([
                \Filament\Navigation\NavigationItem::make('معرض الأعمال العام')
                    ->url(fn (): string => route('portfolio'))
                    ->icon('heroicon-o-globe-alt')
                    ->sort(100)
                    ->openUrlInNewTab(),
            ])

            // ── Middleware ────────────────────────────────────────────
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
            ]);

        // ── اللوجو ─────────────────────────────────────────
        $panelBuilder->brandLogo(fn () => view('filament.brand-logo', [
            'logoUrl' => 'data:image/png;base64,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',
            'appName' => 'رفاق',
        ]))
        ->brandLogoHeight('4rem');

        return $panelBuilder;
    }

    /**
     * يقرأ إعداداً من قاعدة البيانات بشكل آمن.
     * يتجنب الأخطاء إذا لم يكن الجدول موجوداً بعد (أثناء التثبيت).
     */
    private function getSettingsSafely(string $key, mixed $default = null): mixed
    {
        try {
            if (!Schema::hasTable('app_settings')) {
                return $default;
            }
            return AppSetting::get($key, $default);
        } catch (\Exception $e) {
            return $default;
        }
    }
}
