<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Providers\Filament;

use App\Filament\AvatarProviders\LocalAvatarProvider;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(isSimple: false)
            ->brandName(fn () => setting('school_name', config('app.name')))
            ->brandLogo(fn () => media_url(setting('logo')))
            ->brandLogoHeight('2.25rem')
            ->favicon(fn () => media_url(setting('favicon')))
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Slate,
            ])
            ->font('Plus Jakarta Sans', provider: GoogleFontProvider::class)
            ->defaultAvatarProvider(LocalAvatarProvider::class)
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups(['Konten', 'Sekolah', 'Media', 'Kotak Masuk', 'Sistem'])
            ->navigationItems([
                NavigationItem::make('Lihat Situs')
                    ->url(fn () => url('/'), shouldOpenInNewTab: true)
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->sort(-1),
            ])
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): HtmlString => new HtmlString(
                    '<div style="text-align:center;font-size:.75rem;color:#64748b;padding:.5rem 0">'
                    .'Hak Cipta &copy; '.date('Y').' &middot; Dikembangkan oleh '
                    .'<span style="font-weight:600">kangwendhie</span></div>'
                ),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
