<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\AiResponseRules\AiResponseRuleResource;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\AiResponseRule;
use App\Models\Article;
use App\Models\Menu;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\DashboardCustomization;
use Filament\Notifications\Notification;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Dashboard extends BaseDashboard
{
    use UsesDashboardNavigationSettings;
    use WithFileUploads;

    /**
     * @var array<int, mixed>
     */
    public array $articlePhotoUploads = [];

    protected static string $customNavigationKey = 'home';

    protected static ?string $title = 'Bienvenue sur votre tableau de bord';

    protected static ?string $navigationLabel = 'Accueil';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected string $view = 'filament.pages.dashboard';

    public function updateArticlePhoto(int $articleId): void
    {
        $user = Auth::user();

        abort_unless(
            $user instanceof User
            && ($user->isAdmin() || ($user->isAssistant() && Menu::isGrantedToAssistants('articles'))),
            403,
        );

        $upload = $this->articlePhotoUploads[$articleId] ?? null;

        if (! $upload instanceof TemporaryUploadedFile) {
            throw ValidationException::withMessages([
                "articlePhotoUploads.{$articleId}" => 'Choisissez une photo pour cet article.',
            ]);
        }

        $this->validate([
            "articlePhotoUploads.{$articleId}" => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $article = Article::query()->findOrFail($articleId);
        $previousPhoto = $article->photo;

        $article->photo = $upload->storePublicly('articles', 'public');
        $article->save();

        if (is_string($previousPhoto) && $previousPhoto !== '' && $previousPhoto !== $article->photo) {
            Storage::disk('public')->delete($previousPhoto);
        }

        unset($this->articlePhotoUploads[$articleId]);

        Notification::make()
            ->title('Photo de l’article mise à jour')
            ->success()
            ->send();
    }

    /**
     * @return array{
     *     userName: string,
     *     isAdmin: bool,
     *     dashboardAppearance: array<string, array<string, mixed>>,
     *     orderCount: int,
     *     publishedArticleCount: int,
     *     draftArticleCount: int,
     *     accountCount: int|null,
     *     revenueThisMonth: float|null,
     *     revenueTrend: SupportCollection<int, array{label: string, total: float, percentage: int}>|null,
     *     ordersToProcess: int,
     *     pendingWithdrawals: int|null,
     *     messagesToHandle: int,
     *     failedMessages: int,
     *     activeAiResponseRuleCount: int|null,
     *     ordersByStatus: SupportCollection<string, int>,
     *     orderStatusLabels: array<string, string>,
     *     recentOrders: Collection<int, Order>,
     *     recentDraftArticles: Collection<int, Article>,
     *     recentPublishedArticles: Collection<int, Article>,
     *     recentMessages: Collection<int, Message>,
     *     ordersUrl: string,
     *     messagesUrl: string,
     *     aiResponseRulesUrl: string|null
     * }
     */
    protected function getViewData(): array
    {
        $monthStart = now()->startOfMonth();
        $user = Auth::user();
        $customization = app(DashboardCustomization::class);
        $isAdmin = $user instanceof User && $user->isAdmin();
        $ordersByStatus = Order::query()
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn (Order $order): array => [$order->status => (int) $order->total]);
        $orderStatusLabels = [
            'pending' => 'En attente',
            'processing' => 'En préparation',
            'shipped' => 'Expédiées',
            'completed' => 'Terminées',
            'cancelled' => 'Annulées',
        ];
        $revenueTrend = $isAdmin
            ? collect(range(5, 0))
                ->map(function (int $monthsAgo): array {
                    $month = now()->startOfMonth()->subMonths($monthsAgo);

                    return [
                        'label' => $month->format('m/Y'),
                        'total' => (float) Order::query()
                            ->where('status', 'completed')
                            ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                            ->sum('total_amount'),
                    ];
                })
            : null;
        $highestMonthlyRevenue = (float) ($revenueTrend?->max('total') ?? 0);
        $revenueTrend = $revenueTrend?->map(fn (array $month): array => [
            ...$month,
            'percentage' => $highestMonthlyRevenue > 0
                ? (int) round(($month['total'] / $highestMonthlyRevenue) * 100)
                : 0,
        ]);
        $recentOrderColumns = ['id', 'order_number', 'customer_name', 'status', 'created_at'];

        if ($isAdmin) {
            $recentOrderColumns[] = 'total_amount';
        }

        return [
            'userName' => $user?->name ?? 'administrateur',
            'isAdmin' => $isAdmin,
            'dashboardAppearance' => $customization->dashboard('home')['sections'],
            'orderCount' => Order::query()->count(),
            'publishedArticleCount' => Article::query()->where('status', 'published')->count(),
            'draftArticleCount' => Article::query()->where('status', 'draft')->count(),
            'accountCount' => $isAdmin ? User::query()->count() : null,
            'revenueThisMonth' => $isAdmin
                ? (float) Order::query()
                    ->where('status', 'completed')
                    ->where('created_at', '>=', $monthStart)
                    ->sum('total_amount')
                : null,
            'revenueTrend' => $revenueTrend,
            'ordersToProcess' => Order::query()
                ->whereIn('status', ['pending', 'processing'])
                ->count(),
            'pendingWithdrawals' => $isAdmin
                ? Withdrawal::query()->where('status', 'pending')->count()
                : null,
            'messagesToHandle' => Message::query()
                ->whereIn('status', [Message::STATUS_PENDING, Message::STATUS_FAILED])
                ->count(),
            'failedMessages' => Message::query()
                ->where('status', Message::STATUS_FAILED)
                ->count(),
            'activeAiResponseRuleCount' => $isAdmin
                ? AiResponseRule::query()->where('is_active', true)->count()
                : null,
            'ordersByStatus' => $ordersByStatus,
            'orderStatusLabels' => $orderStatusLabels,
            'recentOrders' => Order::query()
                ->latest()
                ->limit(5)
                ->get($recentOrderColumns),
            'recentDraftArticles' => Article::query()
                ->where('status', 'draft')
                ->latest()
                ->limit(5)
                ->get(['id', 'title', 'created_at']),
            'recentPublishedArticles' => Article::query()
                ->published()
                ->with('category')
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->latest('id')
                ->limit(5)
                ->get(['id', 'category_id', 'title', 'photo', 'status', 'is_featured', 'published_at']),
            'articlesUrl' => ArticleResource::getUrl(),
            'recentMessages' => Message::query()
                ->whereIn('status', [Message::STATUS_PENDING, Message::STATUS_FAILED])
                ->latest()
                ->limit(5)
                ->get(['id', 'sender_name', 'subject', 'status', 'created_at']),
            'ordersUrl' => OrderResource::getUrl(),
            'messagesUrl' => MessageResource::getUrl(),
            'aiResponseRulesUrl' => $isAdmin ? AiResponseRuleResource::getUrl() : null,
        ];
    }

    // Les dashbords regroupes dans le meme menu  : Principal
    protected static string|\UnitEnum|null $navigationGroup = 'Tableaux de bord';

    protected static ?int $navigationSort = 1;
}
