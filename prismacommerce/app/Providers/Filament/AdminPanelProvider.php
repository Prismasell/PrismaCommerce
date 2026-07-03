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
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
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
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            // Prisma module-owned Filament resources (M1A-06+).
            ->discoverResources(in: base_path('modules/Permission/Filament/Resources'), for: 'Modules\Permission\Filament\Resources')
            ->discoverResources(in: base_path('modules/User/Filament/Resources'), for: 'Modules\User\Filament\Resources')
            ->discoverResources(in: base_path('modules/Store/Filament/Resources'), for: 'Modules\Store\Filament\Resources')
            ->discoverResources(in: base_path('modules/Product/Filament/Resources'), for: 'Modules\Product\Filament\Resources')
            ->discoverResources(in: base_path('modules/Catalog/Filament/Resources'), for: 'Modules\Catalog\Filament\Resources')
            ->discoverResources(in: base_path('modules/Variant/Filament/Resources'), for: 'Modules\Variant\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverPages(in: base_path('modules/Settings/Filament/Pages'), for: 'Modules\Settings\Filament\Pages')
            ->discoverPages(in: base_path('modules/Plugin/Filament/Pages'), for: 'Modules\Plugin\Filament\Pages')
            ->discoverPages(in: base_path('modules/Theme/Filament/Pages'), for: 'Modules\Theme\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
