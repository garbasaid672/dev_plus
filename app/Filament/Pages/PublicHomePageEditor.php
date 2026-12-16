<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Models\Article;
use App\Models\PublicHomePage;
use App\Models\User;
use App\Services\DashboardCustomization;
use Closure;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;

class PublicHomePageEditor extends Page
{
    use UsesDashboardNavigationSettings;
    use WithFileUploads;

    protected static string $customNavigationKey = 'public_home';

    protected static ?string $title = 'Page d’accueil publique';

    protected static ?string $navigationLabel = 'Page d’accueil';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion';

    protected static ?string $navigationParentItem = 'Personnalisation';

    protected static ?int $navigationSort = 4;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected string $view = 'filament.pages.public-home-page-editor';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public string $newBlockType = 'text';

    public string $newFeaturedArticleId = '';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User
            && ($user->isAdmin() || ($user->isAssistant() && static::canAssistantAccessMenu()));
    }

    public static function getNavigationParentItem(): ?string
    {
        return app(DashboardCustomization::class)->menu('appearance')['label'];
    }

    public function mount(): void
    {
        abort_unless(
            Schema::hasTable('public_home_pages'),
            503,
            'Exécutez php artisan migrate avant de configurer la page d’accueil publique.',
        );

        $this->data = self::prepareEditorData(
            PublicHomePage::query()->find(1)?->draft_content
                ?? PublicHomePage::defaultContent(),
        );
    }

    public function addBlock(string $type): void
    {
        $this->authorizeEditor();

        if (! in_array($type, ['text', 'image', 'video', 'button'], true)) {
            throw ValidationException::withMessages([
                'data.blocks' => 'Le type de bloc choisi n’est pas pris en charge.',
            ]);
        }

        $this->data['blocks'] ??= [];

        if (count($this->data['blocks']) >= 12) {
            throw ValidationException::withMessages([
                'data.blocks' => 'La page ne peut pas contenir plus de 12 blocs.',
            ]);
        }

        $this->data['blocks'][] = [
            'id' => (string) Str::uuid(),
            'type' => $type,
            'title' => '',
            'text' => '',
            'button_url' => '',
            'media_path' => null,
            'image_upload' => null,
            'video_upload' => null,
        ];
    }

    public function addSelectedBlock(): void
    {
        $this->addBlock($this->newBlockType);
    }

    public function removeBlock(int $index): void
    {
        $this->authorizeEditor();
        $this->assertBlockExists($index);

        unset($this->data['blocks'][$index]);
        $this->data['blocks'] = array_values($this->data['blocks']);
    }

    public function moveBlockToTop(int $index): void
    {
        $this->authorizeEditor();
        $this->assertBlockExists($index);

        if ($index === 0) {
            return;
        }

        $block = $this->data['blocks'][$index];
        array_splice($this->data['blocks'], $index, 1);
        array_unshift($this->data['blocks'], $block);
        $this->data['blocks'] = array_values($this->data['blocks']);
    }

    public function moveBlockToBottom(int $index): void
    {
        $this->authorizeEditor();
        $this->assertBlockExists($index);

        if ($index === count($this->data['blocks']) - 1) {
            return;
        }

        $block = $this->data['blocks'][$index];
        array_splice($this->data['blocks'], $index, 1);
        $this->data['blocks'][] = $block;
        $this->data['blocks'] = array_values($this->data['blocks']);
    }

    public function addMenuLink(): void
    {
        $this->authorizeEditor();
        $this->data['menu_links'] ??= [];

        if (count($this->data['menu_links']) >= 20) {
            throw ValidationException::withMessages([
                'data.menu_links' => 'La page ne peut pas contenir plus de 20 liens de menu.',
            ]);
        }

        $this->data['menu_links'][] = [
            'id' => (string) Str::uuid(),
            'label' => '',
            'url' => '',
            'location' => 'header',
        ];
    }

    public function removeMenuLink(int $index): void
    {
        $this->authorizeEditor();

        if (! array_key_exists($index, $this->data['menu_links'] ?? [])) {
            throw ValidationException::withMessages([
                'data.menu_links' => 'Le lien de menu demandé n’existe plus.',
            ]);
        }

        unset($this->data['menu_links'][$index]);
        $this->data['menu_links'] = array_values($this->data['menu_links']);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $ids = array_map('intval', $this->data['featured_article_ids'] ?? []);
        $positions = array_flip($ids);

        return [
            'publishedArticles' => Article::query()
                ->published()
                ->with('category')
                ->orderBy('title')
                ->get(['id', 'category_id', 'title', 'status', 'is_featured']),
            'featuredArticles' => Article::query()
                ->with('category')
                ->whereIn('id', $ids)
                ->get()
                ->sortBy(fn (Article $article): int => $positions[$article->getKey()] ?? PHP_INT_MAX)
                ->values(),
        ];
    }

    public function addFeaturedArticle(): void
    {
        $this->authorizeEditor();

        $validated = $this->validate([
            'newFeaturedArticleId' => ['required', 'integer', 'exists:articles,id'],
        ]);

        $articleId = (int) $validated['newFeaturedArticleId'];

        if (! Article::query()->published()->whereKey($articleId)->exists()) {
            throw ValidationException::withMessages([
                'newFeaturedArticleId' => 'Seuls les articles publiés peuvent être mis en avant sur la page d’accueil.',
            ]);
        }

        $this->data['featured_article_ids'] ??= [];

        if (! in_array($articleId, $this->data['featured_article_ids'], true)
            && count($this->data['featured_article_ids']) < 8) {
            $this->data['featured_article_ids'][] = $articleId;
        }

        $this->newFeaturedArticleId = '';
    }

    public function moveFeaturedArticleUp(int $index): void
    {
        $this->authorizeEditor();

        if ($index <= 0 || ! isset($this->data['featured_article_ids'][$index])) {
            return;
        }

        [$this->data['featured_article_ids'][$index - 1], $this->data['featured_article_ids'][$index]]
            = [$this->data['featured_article_ids'][$index], $this->data['featured_article_ids'][$index - 1]];
    }

    public function moveFeaturedArticleDown(int $index): void
    {
        $this->authorizeEditor();

        if (! isset($this->data['featured_article_ids'][$index], $this->data['featured_article_ids'][$index + 1])) {
            return;
        }

        [$this->data['featured_article_ids'][$index + 1], $this->data['featured_article_ids'][$index]]
            = [$this->data['featured_article_ids'][$index], $this->data['featured_article_ids'][$index + 1]];
    }

    public function removeFeaturedArticle(int $index): void
    {
        $this->authorizeEditor();

        if (! array_key_exists($index, $this->data['featured_article_ids'] ?? [])) {
            throw ValidationException::withMessages([
                'data.featured_article_ids' => 'Cet article n’est plus dans la sélection.',
            ]);
        }

        unset($this->data['featured_article_ids'][$index]);
        $this->data['featured_article_ids'] = array_values($this->data['featured_article_ids']);
    }

    public function saveDraft(): void
    {
        $this->persist(publish: false);
    }

    public function publish(): void
    {
        $this->persist(publish: true);
    }

    public function preview(): void
    {
        $this->authorizeEditor();

        $savedDraft = PublicHomePage::query()->find(1)?->draft_content
            ?? PublicHomePage::defaultContent();

        $hasUpload = collect($this->data['blocks'] ?? [])
            ->contains(fn (mixed $block): bool => is_array($block)
                && (($block['image_upload'] ?? null) instanceof TemporaryUploadedFile
                    || ($block['video_upload'] ?? null) instanceof TemporaryUploadedFile))
            || collect($this->data['images'] ?? [])
                ->contains(fn (mixed $image): bool => $image instanceof TemporaryUploadedFile);

        // Modifications non enregistrées : les sauvegarder en brouillon avant l’aperçu.
        // Sans modification, on laisse la route d’aperçu décider : brouillon différent du publié,
        // ou redirection vers la page d’accueil actuelle si rien n’a changé.
        if ($hasUpload || self::prepareEditorData($this->data) != self::prepareEditorData($savedDraft)) {
            $this->persist(publish: false);
        }

        $this->js("window.open('".route('home.preview')."', '_blank')");
    }

    /**
     * @return array<string, mixed>
     */
    private static function prepareEditorData(array $content): array
    {
        $menuLinks = $content['menu_links'] ?? null;
        $content = array_replace_recursive(PublicHomePage::defaultContent(), $content);

        if (is_array($menuLinks)) {
            $content['menu_links'] = $menuLinks;
        }

        foreach ($content['blocks'] as &$block) {
            $block['image_upload'] = null;
            $block['video_upload'] = null;
        }
        unset($block);

        $content['images'] = array_replace_recursive(
            PublicHomePage::defaultContent()['images'],
            is_array($content['images'] ?? null) ? $content['images'] : [],
        );

        foreach (array_keys(PublicHomePage::defaultContent()['images']) as $imageKey) {
            $content['images']["{$imageKey}_upload"] = null;
        }

        return $content;
    }

    /**
     * @return array<string, array<int, string|Closure>>
     */
    private function rules(): array
    {
        $rules = [
            'data' => ['required', 'array:title,description,button_label,button_url,texts,theme,images,featured_article_ids,menu_links,blocks'],
            'data.title' => ['required', 'string', 'max:120'],
            'data.description' => ['nullable', 'string', 'max:1000'],
            'data.button_label' => ['nullable', 'string', 'max:60'],
            'data.button_url' => ['nullable', 'string', 'max:2048', $this->linkRule()],
            'data.theme' => ['required', 'array:background_color,text_color,accent_color'],
            'data.theme.background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.theme.text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.theme.accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.images' => ['required', 'array:hero_image,abaya_image,fabric_image,perfume_image,scent_image,hero_image_upload,abaya_image_upload,fabric_image_upload,perfume_image_upload,scent_image_upload'],
            'data.images.hero_image' => ['nullable', 'string', 'max:255'],
            'data.images.abaya_image' => ['nullable', 'string', 'max:255'],
            'data.images.fabric_image' => ['nullable', 'string', 'max:255'],
            'data.images.perfume_image' => ['nullable', 'string', 'max:255'],
            'data.images.scent_image' => ['nullable', 'string', 'max:255'],
            'data.images.hero_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.images.abaya_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.images.fabric_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.images.perfume_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.images.scent_image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.featured_article_ids' => ['present', 'array', 'max:8'],
            'data.featured_article_ids.*' => ['integer', 'distinct', 'exists:articles,id'],
            'data.menu_links' => ['present', 'array', 'max:20'],
            'data.menu_links.*' => ['required', 'array:id,label,url,location'],
            'data.menu_links.*.id' => ['required', 'string', 'max:64', 'distinct'],
            'data.menu_links.*.label' => ['required', 'string', 'max:60'],
            'data.menu_links.*.url' => ['required', 'string', 'max:2048', $this->linkRule()],
            'data.menu_links.*.location' => ['required', 'in:header,footer'],
            'data.blocks' => ['present', 'array', 'max:12'],
            'data.blocks.*' => ['required', 'array:id,type,title,text,button_url,media_path,image_upload,video_upload'],
            'data.blocks.*.id' => ['required', 'uuid'],
            'data.blocks.*.type' => ['required', 'in:text,image,video,button'],
            'data.blocks.*.title' => ['nullable', 'string', 'max:120'],
            'data.blocks.*.text' => ['nullable', 'string', 'max:2000'],
            'data.blocks.*.button_url' => ['nullable', 'string', 'max:2048', $this->linkRule()],
            'data.blocks.*.media_path' => ['nullable', 'string', 'max:255'],
            'data.blocks.*.image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'data.blocks.*.video_upload' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:10240'],
        ];

        $rules['data.texts'] = ['nullable', 'array'];

        foreach (array_keys(PublicHomePage::defaultContent()['texts']) as $textKey) {
            $rules['data.texts.'.$textKey] = ['nullable', 'string', 'max:1000'];
        }

        return $rules;
    }

    private function persist(bool $publish): void
    {
        $this->authorizeEditor();
        $validated = $this->validate($this->rules())['data'];
        $page = PublicHomePage::query()->find(1);
        $previousDraft = $page?->draft_content ?? [];
        $previousPublished = $page?->published_content ?? [];

        $this->validateBlocks($validated['blocks'], $previousDraft['blocks'] ?? []);

        $previousMediaPaths = array_unique([
            ...$this->mediaPaths($previousDraft),
            ...$this->mediaPaths($previousPublished),
        ]);
        $content = $this->storeBlockMedia($validated, $previousDraft['blocks'] ?? []);
        $content['images'] = $this->storeHomepageImages($validated['images'], $previousDraft['images'] ?? []);

        $page ??= new PublicHomePage;

        if (! $page->exists) {
            $page->id = 1;
        }

        $page->draft_content = $content;

        if ($publish) {
            $page->published_content = $content;
        }

        $page->save();
        $this->data = self::prepareEditorData($content);

        $currentMediaPaths = array_unique([
            ...$this->mediaPaths($page->draft_content),
            ...$this->mediaPaths($page->published_content ?? []),
        ]);
        $unusedMediaPaths = array_values(array_diff($previousMediaPaths, $currentMediaPaths));

        if ($unusedMediaPaths !== [] && ! Storage::disk('public')->delete($unusedMediaPaths)) {
            Log::warning('Some unused public homepage media could not be deleted.', [
                'paths' => $unusedMediaPaths,
            ]);
        }

        Notification::make()
            ->title($publish ? 'Page d’accueil publiée' : 'Brouillon enregistré')
            ->success()
            ->send();
    }

    /**
     * @param  array<int, array<string, mixed>>  $blocks
     * @param  array<int, array<string, mixed>>  $previousBlocks
     */
    private function validateBlocks(array $blocks, array $previousBlocks): void
    {
        $errors = [];

        foreach ($blocks as $index => $block) {
            if ($block['type'] === 'button') {
                if (blank($block['title'] ?? null)) {
                    $errors["data.blocks.{$index}.title"] = 'Indiquez le texte du bouton.';
                }

                if (blank($block['button_url'] ?? null)) {
                    $errors["data.blocks.{$index}.button_url"] = 'Indiquez le lien du bouton.';
                }

                continue;
            }

            if (! in_array($block['type'], ['image', 'video'], true)) {
                continue;
            }

            $uploadKey = $block['type'] === 'image' ? 'image_upload' : 'video_upload';
            $upload = $block[$uploadKey] ?? null;
            $previous = $this->previousBlock($previousBlocks, $block['id'], $block['type']);
            $previousPath = $previous['media_path'] ?? null;
            $directory = $block['type'] === 'image' ? 'public-home/images/' : 'public-home/videos/';
            $hasPreviousFile = is_string($previousPath)
                && Str::startsWith($previousPath, $directory)
                && Storage::disk('public')->exists($previousPath);

            if (! $upload instanceof TemporaryUploadedFile && ! $hasPreviousFile) {
                $errors["data.blocks.{$index}.{$uploadKey}"] = 'Ajoutez un fichier pour ce bloc.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @param  array<string, mixed>  $content
     * @param  array<int, array<string, mixed>>  $previousBlocks
     * @return array<string, mixed>
     */
    private function storeBlockMedia(array $content, array $previousBlocks): array
    {
        foreach ($content['blocks'] as &$block) {
            $type = $block['type'];
            $previous = $this->previousBlock($previousBlocks, $block['id'], $type);

            if ($type === 'image' || $type === 'video') {
                $uploadKey = $type === 'image' ? 'image_upload' : 'video_upload';
                $directory = $type === 'image' ? 'public-home/images' : 'public-home/videos';
                $upload = $block[$uploadKey] ?? null;

                if ($upload instanceof TemporaryUploadedFile) {
                    $path = $upload->storePublicly($directory, 'public');

                    if (! is_string($path)) {
                        throw new RuntimeException('Le fichier de la page d’accueil n’a pas pu être enregistré.');
                    }

                    $block['media_path'] = $path;
                } else {
                    $block['media_path'] = $previous['media_path'];
                }
            } else {
                unset($block['media_path']);
            }

            unset($block['image_upload'], $block['video_upload']);
        }
        unset($block);

        return $content;
    }

    /**
     * @param  array<int, array<string, mixed>>  $blocks
     * @return array<string, mixed>|null
     */
    private function previousBlock(array $blocks, string $id, string $type): ?array
    {
        foreach ($blocks as $block) {
            if (($block['id'] ?? null) === $id && ($block['type'] ?? null) === $type) {
                return $block;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<int, string>
     */
    private function mediaPaths(array $content): array
    {
        $paths = [];

        foreach ($content['blocks'] ?? [] as $block) {
            if (! is_array($block) || ! is_string($block['media_path'] ?? null)) {
                continue;
            }

            if (Str::startsWith($block['media_path'], ['public-home/images/', 'public-home/videos/'])) {
                $paths[] = $block['media_path'];
            }
        }

        foreach (($content['images'] ?? []) as $imagePath) {
            if (is_string($imagePath) && Str::startsWith($imagePath, 'public-home/images/')) {
                $paths[] = $imagePath;
            }
        }

        return $paths;
    }

    /**
     * @param  array<string, mixed>  $images
     * @param  array<string, mixed>  $previousImages
     * @return array<string, string|null>
     */
    private function storeHomepageImages(array $images, array $previousImages): array
    {
        $stored = [];

        foreach (array_keys(PublicHomePage::defaultContent()['images']) as $slot) {
            $upload = $images["{$slot}_upload"] ?? null;

            if ($upload instanceof TemporaryUploadedFile) {
                $stored[$slot] = $upload->storePublicly('public-home/images', 'public');
            } else {
                $stored[$slot] = is_string($previousImages[$slot] ?? null)
                    ? $previousImages[$slot]
                    : null;
            }
        }

        return $stored;
    }

    private function linkRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            $isInternalPath = is_string($value)
                && Str::startsWith($value, '/')
                && ! Str::startsWith($value, '//');
            $isExternalUrl = is_string($value)
                && filter_var($value, FILTER_VALIDATE_URL) !== false
                && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);

            if (! $isInternalPath && ! $isExternalUrl) {
                $fail('Indiquez un lien interne commençant par / ou une adresse HTTP(S) valide.');
            }
        };
    }

    private function authorizeEditor(): void
    {
        abort_unless(static::canAccess(), 403);
    }

    private function assertBlockExists(int $index): void
    {
        if (! array_key_exists($index, $this->data['blocks'] ?? [])) {
            throw ValidationException::withMessages([
                'data.blocks' => 'Le bloc demandé n’existe plus.',
            ]);
        }
    }
}
