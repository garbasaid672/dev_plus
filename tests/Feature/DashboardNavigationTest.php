<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard as AdminDashboard;
use App\Models\Article;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboards_are_at_the_top_of_the_navigation_and_include_hr(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Tableau de bord RH')
            ->assertSee('Tableau de bord boutique');

        $content = $response->getContent();

        preg_match_all('/fi-sidebar-item-label[^>]*>\s*([^<]+?)\s*</s', $content, $matches);
        $labels = array_values(array_filter(array_map('trim', $matches[1])));

        $this->assertSame(
            ['Accueil', 'Tableau de bord boutique', 'Tableau de bord RH'],
            array_slice($labels, 0, 3),
        );
        $this->assertNotContains('Dashboard', $labels);
    }

    public function test_dashboard_shows_the_published_homepage_articles(): void
    {
        $admin = User::factory()->create();

        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'Abaya Médine Ébène',
            'slug' => 'abaya-medine-ebene',
            'excerpt' => 'Coupe fluide en soie de Médine.',
            'price' => 65000,
            'content' => 'Détails atelier.',
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Articles affichés sur la page d’accueil')
            ->assertSee('Abaya Médine Ébène')
            ->assertSee('À la une');
    }

    public function test_admin_can_change_a_homepage_article_photo_from_the_dashboard(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        $article = Article::create([
            'category_id' => $category->id,
            'title' => 'Abaya Médine Ébène',
            'slug' => 'abaya-medine-ebene',
            'excerpt' => 'Coupe fluide.',
            'price' => 65000,
            'content' => 'Détails.',
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->set('articlePhotoUploads.'.$article->id, UploadedFile::fake()->create('nouvelle-photo.jpg', 120, 'image/jpeg'))
            ->call('updateArticlePhoto', $article->id)
            ->assertHasNoErrors();

        $article->refresh();

        $this->assertIsString($article->photo);
        $this->assertStringStartsWith('articles/', $article->photo);
        Storage::disk('public')->assertExists($article->photo);

        $this->get('/')
            ->assertOk()
            ->assertSee($article->photo);
    }

    public function test_granted_assistant_can_change_a_homepage_article_photo_from_the_dashboard(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $assistant = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
            'profile_completed_at' => now(),
        ]);

        $admin->menuAccess()->attach(Menu::query()
            ->whereIn('name', ['Accueil', 'Articles'])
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
            'excerpt' => 'Sillage.',
            'price' => 45000,
            'content' => 'Notes.',
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        Livewire::actingAs($assistant)
            ->test(AdminDashboard::class)
            ->set('articlePhotoUploads.'.$article->id, UploadedFile::fake()->create('photo-assistant.jpg', 120, 'image/jpeg'))
            ->call('updateArticlePhoto', $article->id)
            ->assertHasNoErrors();

        $this->assertNotEmpty($article->refresh()->photo);
    }
}
