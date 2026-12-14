<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;

class AdminProfile extends Page
{
    protected static ?string $slug = 'profile';

    protected static ?string $title = 'Profil';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.admin-profile';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }
}
