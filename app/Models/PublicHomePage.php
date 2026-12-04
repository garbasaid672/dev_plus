<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicHomePage extends Model
{
    protected $fillable = [
        'draft_content',
        'published_content',
    ];

    protected function casts(): array
    {
        return [
            'draft_content' => 'array',
            'published_content' => 'array',
        ];
    }

    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     button_label: string,
     *     button_url: string,
     *     theme: array{background_color: string, text_color: string, accent_color: string},
     *     menu_links: array<int, array{id: string, label: string, url: string, location: string}>,
     *     blocks: array<int, array<string, mixed>>
     * }
     */
    public static function defaultContent(): array
    {
        return [
            'title' => 'Bienvenue chez DEV_PLUS',
            'description' => 'Découvrez notre univers et nos dernières actualités.',
            'button_label' => '',
            'button_url' => '',
            'theme' => [
                'background_color' => '#f8fafc',
                'text_color' => '#111827',
                'accent_color' => '#2563eb',
            ],
            'menu_links' => [
                [
                    'id' => 'home',
                    'label' => 'Accueil',
                    'url' => '/',
                    'location' => 'header',
                ],
                [
                    'id' => 'administration',
                    'label' => 'Administration',
                    'url' => '/login',
                    'location' => 'header',
                ],
            ],
            'blocks' => [],
        ];
    }
}
