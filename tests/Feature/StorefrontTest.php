<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_without_articles_and_displays_editorial_structure(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Sarahluxury')
            ->assertSee('L’allure')
            ->assertSee('Le geste et le sillage')
            ->assertSee('+229 01 67 51 74 50');
    }

    public function test_homepage_displays_only_published_featured_pieces(): void
    {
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

        Article::create([
            'category_id' => $category->id,
            'title' => 'Abaya Brouillon Cachée',
            'slug' => 'abaya-brouillon',
            'content' => 'Non publiée.',
            'status' => 'draft',
            'is_featured' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Abaya Médine Ébène')
            ->assertSee('65 000 FCFA')
            ->assertDontSee('Abaya Brouillon Cachée');
    }

    public function test_catalog_filters_by_category_search_and_price_sorting(): void
    {
        $abayas = Category::create([
            'name' => 'Abayas',
            'slug' => 'abayas',
            'is_active' => true,
        ]);

        $parfums = Category::create([
            'name' => 'Haute Parfumerie',
            'slug' => 'haute-parfumerie',
            'is_active' => true,
        ]);

        Article::create([
            'category_id' => $abayas->id,
            'title' => 'Abaya Nuit d’Oud',
            'slug' => 'abaya-nuit-oud',
            'price' => 85000,
            'content' => 'Soie fluide.',
            'status' => 'published',
        ]);

        Article::create([
            'category_id' => $parfums->id,
            'title' => 'Extrait Ambre Noir',
            'slug' => 'extrait-ambre-noir',
            'price' => 45000,
            'content' => 'Extrait concentré.',
            'status' => 'published',
        ]);

        $this->get('/catalogue?categorie=abayas')
            ->assertOk()
            ->assertSee('Abaya Nuit d’Oud')
            ->assertDontSee('Extrait Ambre Noir');

        $this->get('/catalogue?q=Ambre')
            ->assertOk()
            ->assertSee('Extrait Ambre Noir')
            ->assertDontSee('Abaya Nuit d’Oud');

        $this->get('/catalogue?sort=price_asc')
            ->assertOk()
            ->assertSeeInOrder(['Extrait Ambre Noir', 'Abaya Nuit d’Oud']);
    }

    public function test_category_route_returns_404_when_inactive(): void
    {
        Category::create([
            'name' => 'Archives Privées',
            'slug' => 'archives-privees',
            'is_active' => false,
        ]);

        $this->get('/categories/archives-privees')->assertNotFound();
    }

    public function test_product_page_displays_variants_starting_price_and_whatsapp_concierge(): void
    {
        $category = Category::create([
            'name' => 'Haute Parfumerie',
            'slug' => 'haute-parfumerie',
            'is_active' => true,
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'Sillage Impérial',
            'slug' => 'sillage-imperial',
            'excerpt' => 'Accord oud, rose de Taïf et ambre gris.',
            'price' => 45000,
            'variants' => [
                ['group' => 'Contenance', 'label' => '30 ml', 'price' => 38000, 'sku' => 'SLX-P01-30', 'in_stock' => true],
                ['group' => 'Contenance', 'label' => '50 ml', 'price' => 52000, 'sku' => 'SLX-P01-50', 'in_stock' => true],
            ],
            'content' => 'Notes boisées et florales.',
            'status' => 'published',
        ]);

        $this->get('/pieces/sillage-imperial')
            ->assertOk()
            ->assertSee('Sillage Impérial')
            ->assertSee('38 000 FCFA')
            ->assertSee('30 ml')
            ->assertSee('50 ml')
            ->assertSee('https://wa.me/2290167517450');
    }

    public function test_draft_product_is_not_accessible_publicly(): void
    {
        $category = Category::create([
            'name' => 'Abayas',
            'slug' => 'abayas',
            'is_active' => true,
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'Pièce en cours',
            'slug' => 'piece-en-cours',
            'content' => 'En atelier.',
            'status' => 'draft',
        ]);

        $this->get('/pieces/piece-en-cours')->assertNotFound();
    }

    public function test_informative_pages_render_successfully(): void
    {
        $this->get('/la-maison')->assertOk()->assertSee('La pudeur pensée comme une architecture en mouvement.');
        $this->get('/atelier-entretien')->assertOk()->assertSee('Coupes, longueurs');
        $this->get('/conciergerie')->assertOk()->assertSee('Conciergerie & Livraison');
    }
}
