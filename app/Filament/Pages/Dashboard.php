<?php

namespace App\Filament\Pages;

use App\Models\Article;
use App\Models\Order;
use App\Models\User;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Bienvenue sur votre tableau de bord';

    protected static ?string $navigationLabel = 'Accueil';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected string $view = 'filament.pages.dashboard';

    /**
     * @return array{userName: string, orderCount: int, publishedArticleCount: int, accountCount: int}
     */
    protected function getViewData(): array
    {
        return [
            'userName' => auth()->user()?->name ?? 'administrateur',
            'orderCount' => Order::query()->count(),
            'publishedArticleCount' => Article::query()->where('status', 'published')->count(),
            'accountCount' => User::query()->count(),
        ];
    }

    // Les dashbords regroupes dans le meme menu  : Principal
    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 1;
}
