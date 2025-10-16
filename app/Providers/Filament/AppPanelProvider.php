<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('/')
            ->login()
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\Filament\App\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\Filament\App\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\Filament\App\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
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
                'role:leader|worker',
            ])
            ->authGuard('web')
            ->darkMode(false)
            ->databaseNotifications()
            ->databaseNotificationsPolling('5s')
            ->renderHook(
                'panels::head.end',
                fn (): string => Blade::render('@auth <meta name="user-id" content="{{ auth()->id() }}"> @endauth'),
            )
            ->renderHook(
                'panels::scripts.before',
                fn (): string => Blade::render('@vite(["resources/js/app.js"])'),
            )
            ->renderHook(
                'panels::body.end',
                fn (): string => view('filament.notification-listener')->render(),
            )
            ->renderHook(
                'panels::styles.after',
                fn (): string => '<style>
        /* Move notification bell to the left */
        [x-cloak] + div > div > div > button[type="button"]:has(svg) {
            margin-right: 1rem;
        }
        
        /* Or target the notification trigger specifically */
        .fi-topbar-item:has([aria-label*="notifications"]) {
            margin-right: 1rem;
        }
        
        /* More specific - target the notification button */
        button[x-data*="notificationsDropdown"] {
            margin-right: 1.5rem !important;
        }
    </style>',
            );
    }
}
