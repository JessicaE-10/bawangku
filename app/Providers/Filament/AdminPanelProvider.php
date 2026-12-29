<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel

            // ==========================================
            // KONFIGURASI PANEL ADMIN
            // ==========================================
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // ==========================================
            // IDENTITAS WEBSITE
            // ==========================================
            ->brandName(
                config('bawangku.name', 'Bawang Goreng Bu Enny')
            )
            ->font('Inter')
            ->darkMode(false)

            // ==========================================
            // TEMA WARNA BAWANGKU
            // ==========================================
            ->colors([
                'primary' => Color::hex('#E9AA32'),
                'success' => Color::hex('#52865A'),
                'danger' => Color::hex('#BA456C'),
                'warning' => Color::hex('#D89427'),
                'info' => Color::hex('#527D8D'),
                'gray' => Color::Stone,
            ])

            // ==========================================
            // KONFIGURASI SIDEBAR
            // ==========================================
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')

            // ==========================================
            // RESOURCE FILAMENT
            // Categories, Products, Orders, Payments
            // ==========================================
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )

            // ==========================================
            // CUSTOM PAGES FILAMENT
            // Dashboard, StoreSettings, SalesReport
            // ==========================================
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

            // ==========================================
            // WIDGET DASHBOARD
            // ==========================================
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )

            // ==========================================
            // MENU WEBSITE PELANGGAN
            // ==========================================
            ->navigationItems([
                NavigationItem::make('Lihat Toko')
                    ->url(
                        fn (): string => url('/'),
                        shouldOpenInNewTab: true
                    )
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->sort(99)
                    ->visible(
                        fn (): bool => Route::has('store.catalog')
                    ),
            ])

            // ==========================================
            // CSS CUSTOM BAWANGKU
            // ==========================================
            ->assets([
                Css::make(
                    'bawangku-admin',
                    asset('css/bawangku-admin.css')
                ),
            ])

            // ==========================================
            // MIDDLEWARE
            // ==========================================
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

            // ==========================================
            // AUTENTIKASI ADMIN
            // ==========================================
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}