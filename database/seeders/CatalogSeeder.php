<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Catalogue de démonstration : 1 catégorie, 4 pièces publiées (3 phares).
     * Idempotent : relancer ce seeder met à jour les mêmes enregistrements.
     */
    public function run(): void
    {
        $category = Category::updateOrCreate(
            ['slug' => 'abayas-couture'],
            [
                'name' => 'Abayas Couture',
                'description' => 'Abayas confectionnées à Cotonou.',
                'is_active' => true,
            ],
        );

        $pieces = [
            [
                'title' => 'Abaya Médine Ébène',
                'slug' => 'abaya-medine-ebene',
                'price' => 65000,
                'is_featured' => true,
                'days' => 3,
                'excerpt' => 'Coupe fluide en soie de Médine.',
                'content' => 'Abaya longue en soie de Médine, finitions main, remise avec les retouches atelier offertes.',
            ],
            [
                'title' => 'Abaya Nour Sable',
                'slug' => 'abaya-nour-sable',
                'price' => 58000,
                'is_featured' => true,
                'days' => 2,
                'excerpt' => 'Écrin sable, tombé impeccable.',
                'content' => 'Abaya sable au tombé fluide, pensée pour le quotidien comme pour les occasions.',
            ],
            [
                'title' => 'Abaya Royale Bordeaux',
                'slug' => 'abaya-royale-bordeaux',
                'price' => 75000,
                'is_featured' => true,
                'days' => 1,
                'excerpt' => 'Bordeaux profond, broderies discrètes.',
                'content' => 'Abaya bordeaux aux broderies discrètes, pièce de soirée de la maison.',
            ],
            [
                'title' => 'Abaya Lina Ivoire',
                'slug' => 'abaya-lina-ivoire',
                'price' => 52000,
                'is_featured' => false,
                'days' => 0,
                'excerpt' => 'Ivoire lumineux, coupe droite.',
                'content' => 'Abaya ivoire à la coupe droite, légère et facile à porter.',
            ],
        ];

        foreach ($pieces as $piece) {
            Article::updateOrCreate(
                ['slug' => $piece['slug']],
                [
                    'category_id' => $category->id,
                    'title' => $piece['title'],
                    'excerpt' => $piece['excerpt'],
                    'content' => $piece['content'],
                    'price' => $piece['price'],
                    'status' => 'published',
                    'is_featured' => $piece['is_featured'],
                    'published_at' => now()->subDays($piece['days']),
                    'variants' => [
                        ['label' => 'Taille M', 'sku' => strtoupper($piece['slug']).'-M', 'in_stock' => true],
                        ['label' => 'Taille L', 'sku' => strtoupper($piece['slug']).'-L', 'in_stock' => true],
                    ],
                ],
            );
        }
    }
}
