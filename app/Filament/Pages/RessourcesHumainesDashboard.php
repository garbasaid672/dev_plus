<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Models\User;
use App\Services\DashboardCustomization;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

class RessourcesHumainesDashboard extends Page
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'hr';

    protected static ?string $title = 'Tableau de bord RH';

    protected static ?string $navigationLabel = 'Tableau de bord RH';

    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected string $view = 'filament.pages.ressources-humaines-dashboard';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }

    /**
     * @return array{dashboardAppearance: array<string, array<string, mixed>>, accountCount: int, adminAccountCount: int, assistantAccountCount: int, accountsCreatedThisMonth: int, accountsWithPhone: int, recentAccounts: Collection<int, User>, accountsUrl: string}
     */
    protected function getViewData(): array
    {
        return [
            'dashboardAppearance' => app(DashboardCustomization::class)->dashboard('hr')['sections'],
            'accountCount' => User::query()->count(),
            'adminAccountCount' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'assistantAccountCount' => User::query()
                ->whereIn('role', [User::ROLE_ASSISTANT, User::ROLE_SUPERVISOR])
                ->count(),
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
                ->get(['id', 'name', 'email', 'phone_number', 'role', 'created_at']),
            'accountsUrl' => Comptes::getUrl(),
        ];
    }
}
