<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use PDOException;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $categories = $this->safeCatalogQuery(
            fn (): Collection => Category::query()
                ->active()
                ->withCount(['articles' => fn (Builder $query): Builder => $query->published()])
                ->orderBy('name')
                ->get(),
            collect(),
        );

        $featuredPieces = $this->safeCatalogQuery(
            fn (): Collection => Article::query()
                ->published()
                ->with('category')
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->latest('id')
                ->limit(4)
                ->get(),
            collect(),
        );

        $abayaCategory = $this->findUniverseCategory($categories, ['abaya', 'abayas', 'couture', 'robe', 'collection']);
        $parfumCategory = $this->findUniverseCategory($categories, ['parfum', 'parfumerie', 'extrait', 'oud', 'fragrance']);

        return view('storefront.home', [
            'categories' => $categories,
            'featuredPieces' => $featuredPieces,
            'abayaCategory' => $abayaCategory,
            'parfumCategory' => $parfumCategory,
        ]);
    }

    public function catalog(Request $request): View
    {
        $categories = $this->safeCatalogQuery(
            fn (): Collection => Category::query()
                ->active()
                ->withCount(['articles' => fn (Builder $query): Builder => $query->published()])
                ->orderBy('name')
                ->get(),
            collect(),
        );

        $activeSlug = trim((string) $request->query('categorie', ''));
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'recent');

        $activeCategory = $activeSlug !== ''
            ? $categories->firstWhere('slug', $activeSlug)
            : null;

        $articles = $this->safeCatalogQuery(
            function () use ($activeCategory, $search, $sort): LengthAwarePaginator {
                $articlesQuery = Article::query()
                    ->published()
                    ->with('category')
                    ->when($activeCategory !== null, fn (Builder $query): Builder => $query->where('category_id', $activeCategory->getKey()))
                    ->when($search !== '', function (Builder $query) use ($search): void {
                        $query->where(function (Builder $subQuery) use ($search): void {
                            $subQuery->where('title', 'like', "%{$search}%")
                                ->orWhere('excerpt', 'like', "%{$search}%")
                                ->orWhere('content', 'like', "%{$search}%");
                        });
                    });

                match ($sort) {
                    'price_asc' => $articlesQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END, price ASC')->latest('id'),
                    'price_desc' => $articlesQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END, price DESC')->latest('id'),
                    default => $articlesQuery->orderByDesc('is_featured')->latest('published_at')->latest('id'),
                };

                return $articlesQuery->paginate(12)->withQueryString();
            },
            new LengthAwarePaginator([], 0, 12),
        );

        return view('storefront.catalog', [
            'categories' => $categories,
            'articles' => $articles,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function category(Request $request, string $slug): View
    {
        $category = Category::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = Category::query()
            ->active()
            ->withCount(['articles' => fn (Builder $query): Builder => $query->published()])
            ->orderBy('name')
            ->get();

        $sort = (string) $request->query('sort', 'recent');

        $articlesQuery = $category->articles()
            ->published()
            ->with('category');

        match ($sort) {
            'price_asc' => $articlesQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END, price ASC')->latest('id'),
            'price_desc' => $articlesQuery->orderByRaw('CASE WHEN price IS NULL THEN 1 ELSE 0 END, price DESC')->latest('id'),
            default => $articlesQuery->orderByDesc('is_featured')->latest('published_at')->latest('id'),
        };

        $articles = $articlesQuery->paginate(12)->withQueryString();

        return view('storefront.category', [
            'category' => $category,
            'categories' => $categories,
            'articles' => $articles,
            'sort' => $sort,
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()
            ->published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPieces = Article::query()
            ->published()
            ->with('category')
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->getKey())
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('storefront.product', [
            'article' => $article,
            'categories' => $this->activeCategories(),
            'relatedPieces' => $relatedPieces,
            'galleryUrls' => $article->galleryUrls(),
            'variants' => $article->normalizedVariants(),
        ]);
    }

    public function maison(): View
    {
        return view('storefront.pages.maison', [
            'categories' => $this->activeCategories(),
        ]);
    }

    public function atelier(): View
    {
        return view('storefront.pages.atelier', [
            'categories' => $this->activeCategories(),
        ]);
    }

    public function conciergerie(): View
    {
        return view('storefront.pages.conciergerie', [
            'categories' => $this->activeCategories(),
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function activeCategories(): Collection
    {
        return $this->safeCatalogQuery(
            fn (): Collection => Category::query()
                ->active()
                ->orderBy('name')
                ->get(),
            collect(),
        );
    }

    /**
     * @template T
     *
     * @param  callable(): T  $callback
     * @param  T  $fallback
     * @return T
     */
    private function safeCatalogQuery(callable $callback, mixed $fallback): mixed
    {
        try {
            return $callback();
        } catch (QueryException|PDOException) {
            return $fallback;
        }
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @param  list<string>  $keywords
     */
    private function findUniverseCategory(Collection $categories, array $keywords): ?Category
    {
        foreach ($keywords as $keyword) {
            $match = $categories->first(
                fn (Category $category): bool => str_contains(mb_strtolower($category->slug.' '.$category->name), $keyword),
            );

            if ($match !== null) {
                return $match;
            }
        }

        return null;
    }
}
