<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

class RessourcesHumainesDashboard extends Page
{
    protected static ?string $title = 'Tableau de bord RH';

    protected static ?string $navigationLabel = 'Tableau de bord RH';

    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected string $view = 'filament.pages.ressources-humaines-dashboard';

    /**
     * @return array{accountCount: int, accountsCreatedThisMonth: int, accountsWithPhone: int, recentAccounts: Collection<int, User>, accountsUrl: string}
     */
    protected function getViewData(): array
    {
        return [
            'accountCount' => User::query()->count(),
            'accountsCreatedThisMonth' => User::query()
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
            'accountsWithPhone' => User::query()
                ->whereNotNull('phone_number')
                ->where('phone_number', '!=', '')
                ->count(),
            'recentAccounts' => User::query()
                ->latest()
                ->limit(6)
                ->get(['id', 'name', 'email', 'phone_number', 'created_at']),
            'accountsUrl' => Comptes::getUrl(),
        ];
    }
}
