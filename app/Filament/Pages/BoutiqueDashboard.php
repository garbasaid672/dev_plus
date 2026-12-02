<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Article;
use App\Models\Order;
use App\Models\User;
use App\Services\DashboardCustomization;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

class BoutiqueDashboard extends Page
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'shop';

    protected static ?string $title = 'Tableau de bord boutique';

    protected static ?string $navigationLabel = 'Tableau de bord de la boutique';

    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected string $view = 'filament.pages.boutique-dashboard';

    /**
     * @return array{isAdmin: bool, userName: string, ordersThisMonth: int, revenueThisMonth: float|null, ordersToProcess: int, publishedArticles: int, salesTrend: array<int, array{label: string, revenue: float, orders: int, x: int, y: int}>, dashboardAppearance: array<string, array<string, mixed>>, recentOrders: Collection<int, Order>, ordersUrl: string, articlesUrl: string}
     */
    protected function getViewData(): array
    {
        $monthStart = now()->startOfMonth();
        $user = auth()->user();
        $isAdmin = $user instanceof User && $user->isAdmin();
        $monthlySales = $isAdmin
            ? collect(range(5, 0))
                ->map(function (int $monthsAgo): array {
                    $month = now()->startOfMonth()->subMonths($monthsAgo);
                    $orders = Order::query()
                        ->where('status', 'completed')
                        ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()]);

                    return [
                        'label' => $month->format('m/Y'),
                        'revenue' => (float) (clone $orders)->sum('total_amount'),
                        'orders' => $orders->count(),
                    ];
                })
            : collect();
        $highestMonthlySales = (float) ($monthlySales->max('revenue') ?? 0);
        $salesTrend = $monthlySales
            ->values()
            ->map(fn (array $month, int $index): array => [
                ...$month,
                'x' => 40 + (int) round($index * (520 / max($monthlySales->count() - 1, 1))),
                'y' => 190 - ($highestMonthlySales > 0
                    ? (int) round(($month['revenue'] / $highestMonthlySales) * 145)
                    : 0),
            ])
            ->all();
        $recentOrderColumns = ['id', 'order_number', 'customer_name', 'status', 'created_at'];

        if ($isAdmin) {
            $recentOrderColumns[] = 'total_amount';
        }

        return [
            'dashboardAppearance' => app(DashboardCustomization::class)->dashboard('shop')['sections'],
            'isAdmin' => $isAdmin,
            'userName' => auth()->user()?->name ?? 'administrateur',
            'ordersThisMonth' => Order::query()
                ->where('created_at', '>=', $monthStart)
                ->count(),
            'revenueThisMonth' => $isAdmin
                ? (float) Order::query()
                    ->where('status', 'completed')
                    ->where('created_at', '>=', $monthStart)
                    ->sum('total_amount')
                : null,
            'ordersToProcess' => Order::query()
                ->whereIn('status', ['pending', 'processing'])
                ->count(),
            'publishedArticles' => Article::query()
                ->where('status', 'published')
                ->count(),
            'salesTrend' => $salesTrend,
            'recentOrders' => Order::query()
                ->latest()
                ->limit(6)
                ->get($recentOrderColumns),
            'ordersUrl' => OrderResource::getUrl(),
            'articlesUrl' => ArticleResource::getUrl(),
        ];
    }
}
