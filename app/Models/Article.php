<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    protected $fillable = [
        'category_id',
        'photo',
        'gallery',
        'title',
        'slug',
        'excerpt',
        'price',
        'variants',
        'content',
        'status',
        'is_featured',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'price' => 'decimal:2',
            'variants' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * @return list<int>
     */
    public static function homepageArticleIds(): array
    {
        if (! Schema::hasTable('public_home_pages')) {
            return [];
        }

        $ids = PublicHomePage::query()->find(1)?->published_content['featured_article_ids'] ?? [];

        if (! is_array($ids)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn (mixed $id): int => is_numeric($id) ? (int) $id : 0,
            $ids,
        )));
    }

    public function scopeOnHomepage(Builder $query): Builder
    {
        $ids = static::homepageArticleIds();

        $query->published();

        return $ids !== []
            ? $query->whereIn('id', $ids)
            : $query->where('is_featured', true);
    }

    /**
     * Articles affichés sur la page d’accueil publique, dans l’ordre choisi
     * dans l’éditeur Page d’accueil (ou les pièces phares publiées par défaut).
     *
     * @return Collection<int, Article>
     */
    /**
     * @param  list<int>|null  $selectedIds  Sélection explicite (aperçu du brouillon) ; null = sélection publiée.
     */
    public static function homepageArticles(?array $selectedIds = null): Collection
    {
        $ids = $selectedIds ?? static::homepageArticleIds();

        if ($ids === []) {
            return static::query()
                ->published()
                ->with('category')
                ->where('is_featured', true)
                ->orderByDesc('published_at')
                ->latest('id')
                ->get();
        }

        $positions = array_flip($ids);

        return static::query()
            ->published()
            ->with('category')
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Article $article): int => $positions[$article->getKey()] ?? PHP_INT_MAX)
            ->values();
    }

    public function coverUrl(): ?string
    {
        return self::resolveMediaUrl($this->photo);
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        $paths = [];

        if (is_string($this->photo) && $this->photo !== '') {
            $paths[] = $this->photo;
        }

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $item) {
                if (is_string($item) && $item !== '') {
                    $paths[] = $item;
                }
            }
        }

        $urls = [];

        foreach (array_unique($paths) as $path) {
            $resolved = self::resolveMediaUrl($path);

            if ($resolved !== null) {
                $urls[] = $resolved;
            }
        }

        return $urls;
    }

    /**
     * @return list<array{label: string, group: ?string, price: ?float, sku: ?string, in_stock: bool}>
     */
    public function normalizedVariants(): array
    {
        if (! is_array($this->variants)) {
            return [];
        }

        $normalized = [];

        foreach ($this->variants as $variant) {
            if (! is_array($variant)) {
                continue;
            }

            $label = trim((string) ($variant['label'] ?? ''));

            if ($label === '') {
                continue;
            }

            $rawPrice = $variant['price'] ?? null;
            $price = is_numeric($rawPrice) ? (float) $rawPrice : null;

            $normalized[] = [
                'label' => $label,
                'group' => filled($variant['group'] ?? null) ? trim((string) $variant['group']) : null,
                'price' => $price,
                'sku' => filled($variant['sku'] ?? null) ? trim((string) $variant['sku']) : null,
                'in_stock' => (bool) ($variant['in_stock'] ?? true),
            ];
        }

        return $normalized;
    }

    public function startingPrice(): ?float
    {
        $variantPrices = array_values(array_filter(
            array_map(
                fn (array $variant): ?float => $variant['price'],
                $this->normalizedVariants(),
            ),
            fn (?float $price): bool => $price !== null,
        ));

        if ($this->price !== null) {
            $base = (float) $this->price;

            return $variantPrices !== [] ? min($base, ...$variantPrices) : $base;
        }

        return $variantPrices !== [] ? min(...$variantPrices) : null;
    }

    public static function formatAmount(?float $amount): ?string
    {
        if ($amount === null) {
            return null;
        }

        return number_format($amount, 0, ',', ' ').' '.config('shop.currency', 'FCFA');
    }

    public static function resolveMediaUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
