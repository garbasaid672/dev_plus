<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Models\Menu;
use App\Models\User;
use App\Services\DashboardCustomization;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AssistantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('assistant')
            ->path('assistant')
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
            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn (): View => view('filament.partials.logout-button'),
            )
            ->profile(null)
            ->userMenu(false)
            ->navigationGroups([])
            ->navigationItems([
                // Tableau de bord de l'assistant
                NavigationItem::make('Accueil')
                    ->icon(Heroicon::OutlinedHome)
                    ->url(fn (): string => Dashboard::getUrl(panel: 'assistant'))
                    ->visible(fn (): bool => auth()->user() instanceof User
                        && auth()->user()->isAssistant()
                        && Dashboard::canAccess())
                    ->sort(1),
                NavigationItem::make('Paramètres')
                    ->icon(Heroicon::User)
                    ->url(fn (): ?string => route('assistant.profile.edit'))
                    ->visible(fn (): bool => auth()->user() instanceof User
                        && auth()->user()->isAssistant()
                        && Menu::isGrantedToAssistants('assistant_profile'))
                    ->sort(2),
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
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
