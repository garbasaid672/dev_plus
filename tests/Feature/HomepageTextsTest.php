<?php

namespace Tests\Feature;

use App\Models\PublicHomePage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTextsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_published_custom_texts(): void
    {
        $content = PublicHomePage::defaultContent();
        $content['texts']['hero_subtitle'] = 'Texte hero personnalisé depuis le dashboard.';
        $content['texts']['selection_title'] = 'Nouvelle sélection';

        PublicHomePage::create([
            'draft_content' => $content,
            'published_content' => $content,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Texte hero personnalisé depuis le dashboard.')
            ->assertSee('Nouvelle sélection');
    }

    public function test_homepage_falls_back_to_default_texts_when_published_texts_are_missing(): void
    {
        PublicHomePage::create([
            'draft_content' => ['title' => 'Ancien contenu'],
            'published_content' => ['title' => 'Ancien contenu'],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Des abayas taillées comme des pièces d’architecture fluide');
    }

    public function test_homepage_falls_back_to_default_when_custom_text_is_empty(): void
    {
        $content = PublicHomePage::defaultContent();
        $content['texts']['hero_subtitle'] = '';

        PublicHomePage::create([
            'draft_content' => $content,
            'published_content' => $content,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Des abayas taillées comme des pièces d’architecture fluide');
    }
}
