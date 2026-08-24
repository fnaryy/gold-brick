<?php

namespace App\Providers\Filament;

use App\Filament\Auth\UsernameLogin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\FontProviders\LocalFontProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Filament admin panel registered at /admin.
 * Themed to match the Gold Brick brand (coral primary, soft blue background).
 */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(UsernameLogin::class)
            ->brandName('Голд Брикс · Админ-панель')
            ->brandLogo(asset('img/kubik.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('img/kubik.png'))
            ->colors([
                // Coral as primary accent, with supporting brand tones.
                'primary' => Color::hex('#ee6c4d'),
                'gray'    => Color::Slate,
                'info'    => Color::hex('#2c6bf0'),
                'success' => Color::hex('#4ba76c'),
                'warning' => Color::hex('#f4c52d'),
                'danger'  => Color::Rose,
            ])
            // Use a local/system font (no url) so Filament does NOT fetch a web
            // font from fonts.bunny.net on every page — that external request
            // was adding ~1.5s to each admin load. The actual font-family is
            // pinned to a system stack in public/css/admin.css.
            ->font('Manrope', provider: LocalFontProvider::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            // Inject brand stylesheet into the panel head so we don't need a
            // full Filament theme build pipeline.
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<link rel="stylesheet" href="'.asset('css/admin.css').'?v='.@filemtime(public_path('css/admin.css')).'">'
            )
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
    }
}
