<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Article;
use App\Models\Order;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

class BoutiqueDashboard extends Page
{
    protected static ?string $title = 'Tableau de bord boutique';

    protected static ?string $navigationLabel = 'Tableau de bord de la boutique';

    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected string $view = 'filament.pages.boutique-dashboard';

    /**
     * @return array{ordersThisMonth: int, revenueThisMonth: float, ordersToProcess: int, publishedArticles: int, recentOrders: Collection<int, Order>, ordersUrl: string, articlesUrl: string}
     */
    protected function getViewData(): array
    {
        $monthStart = now()->startOfMonth();

        return [
            'ordersThisMonth' => Order::query()
                ->where('created_at', '>=', $monthStart)
                ->count(),
            'revenueThisMonth' => (float) Order::query()
                ->where('status', 'completed')
                ->where('created_at', '>=', $monthStart)
                ->sum('total_amount'),
            'ordersToProcess' => Order::query()
                ->whereIn('status', ['pending', 'processing'])
                ->count(),
            'publishedArticles' => Article::query()
                ->where('status', 'published')
                ->count(),
            'recentOrders' => Order::query()
                ->latest()
                ->limit(6)
                ->get(['id', 'order_number', 'customer_name', 'total_amount', 'status', 'created_at']),
            'ordersUrl' => OrderResource::getUrl(),
            'articlesUrl' => ArticleResource::getUrl(),
        ];
    }
}
