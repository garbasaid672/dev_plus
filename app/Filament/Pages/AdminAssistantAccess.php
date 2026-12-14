<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use App\Models\User;
use Filament\Pages\Page;

class AdminAssistantAccess extends Page
{
    protected static ?string $slug = 'assistant/access';

    protected static ?string $title = 'Accès Assistant';

    protected static bool $shouldRegisterNavigation = false;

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
