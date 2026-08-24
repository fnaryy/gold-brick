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
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Filament panel for museum reception staff, registered at /reception.
 *
 * Separate from AdminPanelProvider on purpose — cashiers only see the
 * cash register (Cashier page), monthly stats and their own sales history,
 * never bookings/events/content. Same brand theme (see admin.css, reused
 * as-is — it's panel-agnostic Filament CSS, not admin-specific).
 */
class ReceptionPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('reception')
            ->path('reception')
            ->login(UsernameLogin::class)
            ->brandName('Голд Брикс · Ресепшен')
            ->brandLogo(asset('img/kubik.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('img/kubik.png'))
            ->colors([
                'primary' => Color::hex('#ee6c4d'),
                'gray'    => Color::Slate,
                'info'    => Color::hex('#2c6bf0'),
                'success' => Color::hex('#4ba76c'),
                'warning' => Color::hex('#f4c52d'),
                'danger'  => Color::Rose,
            ])
            ->font('Manrope', provider: LocalFontProvider::class)
            ->discoverResources(in: app_path('Filament/Reception/Resources'), for: 'App\\Filament\\Reception\\Resources')
            ->discoverPages(in: app_path('Filament/Reception/Pages'), for: 'App\\Filament\\Reception\\Pages')
            // No Pages\Dashboard::class here on purpose — the Cashier page
            // (slug '') is the panel's landing page instead.
            // Widgets used by Statistics (see getWidgets()) MUST be discovered
            // here too — Filament only registers a widget class with Livewire's
            // component registry (Livewire::component(...)) when it goes through
            // ->widgets()/discoverWidgets(). Without it, Livewire's fallback
            // name<->class round-trip breaks for any class outside the
            // App\Livewire namespace and every widget 500s with
            // "Unable to find component".
            ->discoverWidgets(in: app_path('Filament/Reception/Widgets'), for: 'App\\Filament\\Reception\\Widgets')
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
