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
use Filament\Navigation\MenuItem;
use Filament\Facades\Filament;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\Facades\Route;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->passwordReset(\App\Filament\Pages\Auth\RequestPasswordReset::class, \App\Filament\Pages\Auth\ResetPassword::class)
            ->brandName('NepCafe')
            ->font('Poppins')
            ->colors([
                'primary' => \Filament\Support\Colors\Color::hex('#D11218'),
            ])
            ->tenant(\App\Models\Restaurant::class, slugAttribute: 'subdomain', ownershipRelationship: 'restaurant')
            ->tenantDomain('{tenant}.' . parse_url(config('app.url'), PHP_URL_HOST))
            ->tenantRoutePrefix(null)
            ->tenantMiddleware([
                \App\Http\Middleware\EnsureSubscriptionIsActive::class,
            ], isPersistent: true)
            ->tenantMenuItems([
                MenuItem::make()
                    ->label(fn (): string => "View " . Filament::getTenant()->name . " Website")
                    ->icon('heroicon-o-globe-alt')
                    ->url(fn (): string => Filament::getTenant()->custom_domain 
                        ? "http://" . Filament::getTenant()->custom_domain 
                        : "http://" . Filament::getTenant()->subdomain . "." . parse_url(config('app.url'), PHP_URL_HOST), shouldOpenInNewTab: true),
                MenuItem::make()
                    ->label('Billing & Subscription')
                    ->icon('heroicon-o-credit-card')
                    ->url(fn (): string => \App\Filament\Pages\Billing::getUrl()),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ]);
    }
}
