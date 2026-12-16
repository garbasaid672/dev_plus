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
     *     texts: array<string, string>,
     *     theme: array{background_color: string, text_color: string, accent_color: string},
     *     images: array{hero_image: string|null, abaya_image: string|null, fabric_image: string|null, perfume_image: string|null, scent_image: string|null},
     *     featured_article_ids: array<int, int>,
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
            'texts' => [
                'hero_kicker' => 'Campagne 01 · Cotonou & Sur-Mesure',
                'hero_title_1' => 'L’allure',
                'hero_title_2' => 'silencieuse.',
                'hero_subtitle' => 'Des abayas taillées comme des pièces d’architecture fluide et des extraits de parfum pensés comme une seconde peau.',
                'hero_cta_catalog' => 'Découvrir la collection',
                'hero_cta_perfume' => 'Haute Parfumerie',
                'hero_opening_label' => 'Pièce d’ouverture',
                'hero_caption' => 'Portrait éditorial en pied — Abaya soie de Médine en mouvement, lumière rasante sur décor minéral.',
                'craft_caption' => 'Macro atelier — Broderie ton sur ton, passementerie fine et fluidité du crêpe de soie.',
                'craft_kicker' => '01 / La Signature',
                'craft_title' => 'Une élégance qui ne cherche jamais à convaincre par l’excès.',
                'craft_text' => 'Chez Sarahluxury ABAYA, chaque pièce naît de la retenue : un tombé net qui accompagne la démarche, des matières respirantes adaptées aux climats chauds, et des finitions intérieures aussi soignées que le drapé visible.',
                'craft_point1_title' => 'Matières nobles',
                'craft_point1_text' => 'Soie de Médine sélectionnée, crêpe fluide et lin lavé au tombé architectural.',
                'craft_point2_title' => 'Justesse des longueurs',
                'craft_point2_text' => 'Coupes étudiées du 52 au 60 avec ajustement atelier sur simple demande.',
                'craft_cta' => 'Lire l’histoire de la Maison',
                'univers_kicker' => '02 / Deux Univers',
                'univers_title' => 'Le geste et le sillage',
                'univers_cta_all' => 'Voir tout le catalogue',
                'abaya_caption' => 'Campagne Abayas Couture — Silhouette élancée, manches drapées, lumière naturelle d’atelier.',
                'abaya_kicker' => 'Vestiaire',
                'abaya_explore' => 'Explorer →',
                'perfume_caption' => 'Nature morte sensorielle — Flacon ambré posé sur pierre brute, reflets chauds.',
                'perfume_kicker' => 'Olfactif',
                'perfume_explore' => 'Explorer →',
                'selection_kicker' => '03 / Sélection Choisie',
                'selection_title' => 'Pièces de la saison',
                'selection_text' => 'Chaque pièce est produite en série limitée afin de préserver la tenue des coupes et la rareté des étoffes.',
                'scent_caption' => 'Clair-obscur olfactif — Verre fumé, bois de oud, résine d’ambre et étoffe sombre.',
                'scent_kicker' => '04 / Architecture Olfactive',
                'scent_title' => 'Le sillage comme dernière étoffe.',
                'scent_text' => 'Conçus pour dialoguer avec les fibres naturelles, nos extraits privilégient la tenue lente et la profondeur sans lourdeur.',
                'scent_head_label' => 'Tête',
                'scent_head_value' => 'Bergamote noire, safran sec, cardamome',
                'scent_heart_label' => 'Cœur',
                'scent_heart_value' => 'Rose de Taïf, encens oliban, iris poudré',
                'scent_base_label' => 'Fond',
                'scent_base_value' => 'Oud doux, ambre gris, santal lacté',
                'scent_cta' => 'Explorer les sillages',
                'service_kicker' => '05 / Service Maison',
                'service_title' => 'Un accompagnement à la mesure de chaque pièce.',
                'service1_title' => 'Ajustement atelier',
                'service1_text' => 'Conseil personnalisé sur la stature et ajustement de longueur avant expédition.',
                'service2_title' => 'Livraison soignée',
                'service2_text' => 'Écrin maison, papier de soie parfumé et remise en main propre à Cotonou ou expédition suivie.',
                'service3_title' => 'Conciergerie directe',
                'service3_text' => 'Échangez directement sur WhatsApp pour vérifier une teinte, une disponibilité ou une note olfactive.',
                'advice_text' => 'Besoin d’un conseil privé sur une coupe ou un parfum ?',
                'advice_cta' => 'Contacter la conciergerie',
            ],
            'theme' => [
                'background_color' => '#f8fafc',
                'text_color' => '#111827',
                'accent_color' => '#2563eb',
            ],
            'images' => [
                'hero_image' => null,
                'abaya_image' => null,
                'fabric_image' => null,
                'perfume_image' => null,
                'scent_image' => null,
            ],
            'featured_article_ids' => [],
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
