<?php

namespace App\Filament\Concerns;

use App\Models\Menu;
use App\Models\User;
use App\Services\DashboardCustomization;
use Illuminate\Contracts\Support\Htmlable;
use UnitEnum;

trait UsesDashboardNavigationSettings
{
    public static function getNavigationLabel(): string|Htmlable
    {
        $menu = app(DashboardCustomization::class)->menu(static::$customNavigationKey);

        return $menu['label'] ?: parent::getNavigationLabel();
    }

    public static function getNavigationSort(): ?int
    {
        return (int) app(DashboardCustomization::class)->menu(static::$customNavigationKey)['sort'];
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return app(DashboardCustomization::class)->groupLabel(parent::getNavigationGroup());
    }

    public static function shouldRegisterNavigation(): bool
    {
        return parent::shouldRegisterNavigation()
            && app(DashboardCustomization::class)->menuIsVisible(static::$customNavigationKey)
            && static::canAssistantAccessMenu();
    }

    public static function canAccess(): bool
    {
        return parent::canAccess() && static::canAssistantAccessMenu();
    }

    protected static function canAssistantAccessMenu(): bool
    {
        $user = auth()->user();

        return ! ($user instanceof User && $user->isAssistant())
            || Menu::isGrantedToAssistants(static::$customNavigationKey);
    }
}
