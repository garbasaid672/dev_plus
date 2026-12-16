<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use App\Models\User;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class AdminAssistantAccess extends Page
{
    protected static ?string $slug = 'assistant/access';

    protected static ?string $title = 'Accès Assistant';

    protected static ?string $navigationLabel = 'Accès Assistant';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion';

    protected static ?int $navigationSort = 5;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected string $view = 'filament.pages.admin-assistant-access';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }

    protected function getViewData(): array
    {
        $admin = auth()->user();

        return [
            'admin' => $admin,
            'menus' => Menu::query()->get(),
            'adminMenus' => $admin instanceof User
                ? $admin->menuAccess()->pluck('menus.id')->all()
                : [],
        ];
    }
}
