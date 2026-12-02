<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Parametres;
use App\Services\DashboardCustomization;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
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
        $navigationGroups = array_map(
            fn (string $group): NavigationGroup => NavigationGroup::make(
                fn (): string => (string) app(DashboardCustomization::class)->groupLabel($group),
            ),
            array_values(DashboardCustomization::defaults()['groups']),
        );

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName(fn (): string => app(DashboardCustomization::class)->all()['brand_name'])
            ->colors(fn (): array => [
                'primary' => Color::hex(app(DashboardCustomization::class)->theme()['primary_color']),
                'gray' => Color::Slate,
                'warning' => Color::Orange,
            ])
            ->topNavigation(fn (): bool => app(DashboardCustomization::class)->all()['navigation_position'] === 'top')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): View => view('filament.partials.dashboard-theme', [
                    'theme' => app(DashboardCustomization::class)->theme(),
                ]),
            )
            ->widgets([
                AccountWidget::class,
            ])
            ->profile(Parametres::class, isSimple: false)
            ->navigationGroups($navigationGroups)
            ->navigationItems([
                NavigationItem::make(fn (): string => app(DashboardCustomization::class)->menu('profile')['label'])
                    ->group(fn (): string => (string) app(DashboardCustomization::class)->groupLabel('Gestion'))
                    ->icon(Heroicon::OutlinedCog6Tooth)
                    ->sort(fn (): int => app(DashboardCustomization::class)->menu('profile')['sort'])
                    ->url(fn (): ?string => filament()->getCurrentPanel()->getProfileUrl())
                    ->isActiveWhen(fn (): bool => request()->routeIs(
                        filament()->getCurrentPanel()->generateRouteName('auth.profile'),
                    )),
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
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
