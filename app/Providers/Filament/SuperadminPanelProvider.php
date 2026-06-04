<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SuperadminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('superadmin')
            ->path('super-admin')
            ->domain(parse_url(config('app.url'), PHP_URL_HOST))
            ->login(\App\Filament\Superadmin\Pages\SuperAdminLogin::class)
            ->passwordReset()
            ->brandName(fn () => \App\Models\PlatformSetting::get()->site_name . ' Control Center')
            ->favicon(fn () => \App\Models\PlatformSetting::get()->favicon ? \Illuminate\Support\Facades\Storage::url(\App\Models\PlatformSetting::get()->favicon) : null)
            ->font('Outfit')
            ->colors([
                'primary' => Color::Red,
                'gray' => Color::Zinc,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->discoverResources(in: app_path('Filament/Superadmin/Resources'), for: 'App\\Filament\\Superadmin\\Resources')
            ->discoverPages(in: app_path('Filament/Superadmin/Pages'), for: 'App\\Filament\\Superadmin\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Superadmin/Widgets'), for: 'App\\Filament\\Superadmin\\Widgets')
            ->widgets([
                // Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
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
            ])
            ->renderHook(
                'panels::styles.after',
                fn (): string => "
                    <style>
                        .fi-main { background: #09090b !important; }
                        .fi-sidebar { border-right: 1px solid rgba(255,255,255,0.05) !important; background: #09090b !important; }
                        .fi-topbar { background: rgba(9, 9, 11, 0.8) !important; backdrop-filter: blur(12px) !important; border-bottom: 1px solid rgba(255,255,255,0.05) !important; }
                        
                        /* Premium Card Glow */
                        .fi-wi-stats-overview-stat {
                            background: rgba(24, 24, 27, 0.5) !important;
                            border: 1px solid rgba(255,255,255,0.05) !important;
                            backdrop-filter: blur(10px) !important;
                            transition: all 0.3s ease !important;
                        }
                        .fi-wi-stats-overview-stat:hover {
                            border-color: rgba(209, 18, 24, 0.3) !important;
                            box-shadow: 0 0 30px rgba(209, 18, 24, 0.1) !important;
                        }
                        
                        /* Modern Table Design */
                        .fi-ta-ctn {
                            border-radius: 1.5rem !important;
                            overflow: hidden !important;
                            border: 1px solid rgba(255,255,255,0.05) !important;
                        }
                        
                        /* Custom Scrollbar */
                        ::-webkit-scrollbar { width: 6px; }
                        ::-webkit-scrollbar-track { background: transparent; }
                        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
                        ::-webkit-scrollbar-thumb:hover { background: #d11218; }
                    </style>
                ",
            );
    }
}
