<?php

namespace Tests\Feature;

use App\Filament\Pages\PublicHomePageEditor;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Articles\Pages\ManageArticles;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Menu;
use App\Models\PublicHomePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AssistantAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_public_home_editor_and_preview_the_draft(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(PublicHomePageEditor::getUrl(panel: 'admin'))
            ->assertOk()
            ->assertSee('Prévisualiser la page')
            ->assertSee('En-tête et pied de page')
            ->assertSee('Images de la page d’accueil')
            ->assertSee('Blocs de contenu');

        // Sans brouillon distinct du contenu publié, la prévisualisation ouvre la page d’accueil actuelle.
        $this->actingAs($admin)
            ->get(route('home.preview'))
            ->assertRedirect(route('home'));

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('silencieuse');
    }

    public function test_preview_shows_the_real_homepage_with_the_draft_when_it_differs_from_the_published_content(): void
    {
        $admin = User::factory()->create();

        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        $article = Article::create([
            'category_id' => $category->id,
            'title' => 'Article du brouillon en aperçu',
            'slug' => 'article-brouillon-apercu',
            'excerpt' => 'En aperçu.',
            'price' => 60000,
            'content' => 'Contenu.',
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        $draft = PublicHomePage::defaultContent();
        $draft['featured_article_ids'] = [$article->id];

        PublicHomePage::query()->create([
            'draft_content' => $draft,
            'published_content' => PublicHomePage::defaultContent(),
        ]);

        $this->actingAs($admin)
            ->get(route('home.preview'))
            ->assertOk()
            ->assertSee('Aperçu du brouillon')
            ->assertSee('silencieuse')
            ->assertSee('Article du brouillon en aperçu');
    }

    public function test_editor_preview_without_changes_saves_no_draft(): void
    {
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->call('preview')
            ->assertHasNoErrors();

        $this->assertSame(0, PublicHomePage::query()->count());
    }

    public function test_editor_preview_with_changes_saves_the_draft(): void
    {
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->set('data.title', 'Titre modifié dans l’éditeur')
            ->call('preview')
            ->assertHasNoErrors();

        $this->assertSame(
            'Titre modifié dans l’éditeur',
            PublicHomePage::query()->find(1)?->draft_content['title'] ?? null,
        );
    }

    public function test_saving_a_draft_then_previewing_shows_the_modifications(): void
    {
        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->set('data.title', 'Titre enregistré en brouillon')
            ->call('saveDraft')
            ->assertHasNoErrors()
            ->call('preview')
            ->assertHasNoErrors();

        $this->actingAs($admin)
            ->get(route('home.preview'))
            ->assertOk()
            ->assertSee('Aperçu du brouillon')
            ->assertSee('silencieuse');
    }

    public function test_preview_shows_the_modified_homepage_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('public-home/images/hero-brouillon.webp', 'contenu');

        $admin = User::factory()->create();

        $draft = PublicHomePage::defaultContent();
        $draft['images']['hero_image'] = 'public-home/images/hero-brouillon.webp';

        PublicHomePage::query()->create([
            'draft_content' => $draft,
            'published_content' => PublicHomePage::defaultContent(),
        ]);

        $this->actingAs($admin)
            ->get(route('home.preview'))
            ->assertOk()
            ->assertSee('hero-brouillon.webp');
    }

    public function test_editor_can_replace_the_homepage_hero_image_and_published_image_appears_on_the_homepage(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->set('data.images.hero_image_upload', UploadedFile::fake()->create('hero.jpg', 120, 'image/jpeg'))
            ->call('saveDraft')
            ->assertHasNoErrors();

        $heroPath = PublicHomePage::query()->find(1)?->draft_content['images']['hero_image'] ?? null;

        $this->assertIsString($heroPath);
        $this->assertStringStartsWith('public-home/images/', $heroPath);
        Storage::disk('public')->assertExists($heroPath);

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->call('publish')
            ->assertHasNoErrors();

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee($heroPath);
    }

    public function test_all_published_homepage_images_appear_in_their_homepage_sections(): void
    {
        Storage::fake('public');

        foreach (['hero', 'abaya', 'fabric', 'perfume', 'scent'] as $slot) {
            Storage::disk('public')->put("public-home/images/{$slot}-publiee.webp", 'contenu');
        }

        $published = PublicHomePage::defaultContent();
        $published['images'] = [
            'hero_image' => 'public-home/images/hero-publiee.webp',
            'abaya_image' => 'public-home/images/abaya-publiee.webp',
            'fabric_image' => 'public-home/images/fabric-publiee.webp',
            'perfume_image' => 'public-home/images/perfume-publiee.webp',
            'scent_image' => 'public-home/images/scent-publiee.webp',
        ];

        PublicHomePage::query()->create([
            'draft_content' => $published,
            'published_content' => $published,
        ]);

        $response = $this->get('/')->assertOk();

        foreach (['hero', 'abaya', 'fabric', 'perfume', 'scent'] as $slot) {
            $response->assertSee("public-home/images/{$slot}-publiee.webp");
        }
    }

    public function test_assistant_only_accesses_menus_granted_by_the_admin(): void
    {
        $admin = User::factory()->create();
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
            'profile_completed_at' => now(),
        ]);

        $articlesMenu = Menu::query()->where('name', 'Articles')->sole();

        $this->actingAs($admin)
            ->put(route('admin.assistant.access.update'), [
                'menu_ids' => [$articlesMenu->id],
            ])
            ->assertRedirect('/admin/assistant/access');

        $this->assertTrue(Menu::isGrantedToAssistants('articles'));
        $this->assertFalse(Menu::isGrantedToAssistants('orders'));

        $this->actingAs($assistant)
            ->get(ArticleResource::getUrl('index', panel: 'admin'))
            ->assertOk();

        $this->actingAs($assistant)
            ->get(OrderResource::getUrl('index', panel: 'admin'))
            ->assertForbidden();
    }

    public function test_granted_assistant_can_personalize_the_homepage_and_modify_articles(): void
    {
        $admin = User::factory()->create();
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
            'profile_completed_at' => now(),
        ]);

        $admin->menuAccess()->attach(Menu::query()
            ->whereIn('name', ['Accueil', 'Articles', 'Page d’accueil'])
            ->pluck('id')
            ->all());

        $category = Category::create([
            'name' => 'Parfums',
            'slug' => 'parfums',
            'is_active' => true,
        ]);

        $article = Article::create([
            'category_id' => $category->id,
            'title' => 'Extrait de parfum',
            'slug' => 'extrait-de-parfum',
            'excerpt' => 'Sillage oriental.',
            'price' => 45000,
            'content' => 'Notes de bois.',
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($assistant)
            ->get(PublicHomePageEditor::getUrl(panel: 'admin'))
            ->assertOk();

        Livewire::actingAs($assistant)
            ->test(PublicHomePageEditor::class)
            ->set('data.title', 'Titre modifié par l’assistant')
            ->call('saveDraft')
            ->assertHasNoErrors();

        $this->assertSame(
            'Titre modifié par l’assistant',
            PublicHomePage::query()->find(1)?->draft_content['title'] ?? null,
        );

        Livewire::actingAs($assistant)
            ->test(ManageArticles::class)
            ->callTableAction('edit', $article, [
                'title' => 'Extrait de parfum modifié',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame('Extrait de parfum modifié', $article->refresh()->title);
    }

    public function test_editor_selected_articles_appear_on_the_homepage_in_order_and_in_the_articles_filter(): void
    {
        $admin = User::factory()->create();

        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        $first = Article::create([
            'category_id' => $category->id,
            'title' => 'Première pièce sélectionnée',
            'slug' => 'premiere-piece',
            'excerpt' => 'Première.',
            'price' => 60000,
            'content' => 'Contenu.',
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        $second = Article::create([
            'category_id' => $category->id,
            'title' => 'Seconde pièce sélectionnée',
            'slug' => 'seconde-piece',
            'excerpt' => 'Seconde.',
            'price' => 55000,
            'content' => 'Contenu.',
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(PublicHomePageEditor::class)
            ->set('data.featured_article_ids', [$second->id, $first->id])
            ->call('publish')
            ->assertHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Seconde pièce sélectionnée', 'Première pièce sélectionnée']);

        Livewire::actingAs($admin)
            ->test(ManageArticles::class)
            ->filterTable('on_homepage', true)
            ->assertCanSeeTableRecords([$first, $second]);
    }

    public function test_assistant_cannot_update_access_grants(): void
    {
        $assistant = User::factory()->create(['role' => User::ROLE_ASSISTANT]);
        $articlesMenu = Menu::query()->where('name', 'Articles')->sole();

        $this->actingAs($assistant)
            ->put(route('admin.assistant.access.update'), [
                'menu_ids' => [$articlesMenu->id],
            ])
            ->assertForbidden();

        $this->assertFalse(Menu::isGrantedToAssistants('articles'));
    }
}
