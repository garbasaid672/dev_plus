<?php

namespace App\Services;

use App\Models\DashboardSetting;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use UnitEnum;

class DashboardCustomization
{
    /**
     * @var array<string, mixed>|null
     */
    private ?array $settings = null;

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'brand_name' => 'DEV_PLUS',
            'navigation_position' => 'sidebar',
            'theme' => [
                'primary_color' => '#B89362',
                'sidebar_color' => '#0A0A0A',
                'sidebar_accent_color' => '#D4AF7C',
                'content_background_color' => '#F8F6F1',
            ],
            'groups' => self::defaultGroups(),
            'menus' => [
                'home' => ['label' => 'Accueil', 'visible' => true, 'sort' => 1],
                'shop' => ['label' => 'Tableau de bord boutique', 'visible' => true, 'sort' => 2],
                'hr' => ['label' => 'Tableau de bord RH', 'visible' => true, 'sort' => 3],
                'wallet' => ['label' => 'Wallet', 'visible' => true, 'sort' => 1],
                'accounts' => ['label' => 'Comptes', 'visible' => false, 'sort' => 1],
                'orders' => ['label' => 'Commandes', 'visible' => true, 'sort' => 1],
                'articles' => ['label' => 'Articles', 'visible' => true, 'sort' => 1],
                'categories' => ['label' => 'Catégories', 'visible' => true, 'sort' => 2],
                'messages' => ['label' => 'Messages', 'visible' => true, 'sort' => 1],
                'ai_rules' => ['label' => 'Réponses IA', 'visible' => true, 'sort' => 2],
                'withdrawals' => ['label' => 'Retraits', 'visible' => true, 'sort' => 1],
                'appearance' => ['label' => 'Personnalisation', 'visible' => true, 'sort' => 3],
                'public_home' => ['label' => 'Page d’accueil', 'visible' => true, 'sort' => 4],
            ],
            'dashboards' => [
                'home' => [
                    'sections' => [
                        'hero' => [
                            'label' => 'Bandeau d’accueil',
                            'title' => 'Bonjour, Admin',
                            'description' => 'Voici les priorités et les indicateurs de votre activité.',
                            'visible' => true,
                            'sort' => 10,
                        ],
                        'metrics' => [
                            'label' => 'Indicateurs clés',
                            'title' => 'Indicateurs clés',
                            'description' => 'Les chiffres importants de votre activité.',
                            'visible' => true,
                            'sort' => 20,
                        ],
                        'revenue' => [
                            'label' => 'Évolution des revenus',
                            'title' => 'Évolution du chiffre d’affaires',
                            'description' => 'Montant des commandes terminées, regroupées par date de création.',
                            'visible' => true,
                            'sort' => 30,
                        ],
                        'orders_status' => [
                            'label' => 'Commandes par statut',
                            'title' => 'Commandes par statut',
                            'description' => 'Répartition des commandes enregistrées.',
                            'visible' => true,
                            'sort' => 40,
                        ],
                        'messages' => [
                            'label' => 'Messages à traiter',
                            'title' => 'Messages à traiter',
                            'description' => 'Les messages en attente ou dont la réponse automatique a échoué.',
                            'visible' => true,
                            'sort' => 50,
                        ],
                        'recent_orders' => [
                            'label' => 'Commandes récentes',
                            'title' => 'Commandes récentes',
                            'description' => 'Les cinq dernières commandes enregistrées.',
                            'visible' => true,
                            'sort' => 60,
                        ],
                        'drafts' => [
                            'label' => 'Brouillons à vérifier',
                            'title' => 'Brouillons à vérifier',
                            'description' => 'Les cinq derniers articles non publiés.',
                            'visible' => true,
                            'sort' => 70,
                        ],
                        'featured_articles' => [
                            'label' => 'Articles de la page d’accueil',
                            'title' => 'Articles affichés sur la page d’accueil',
                            'description' => 'Les articles publiés mis en avant sur la page d’accueil publique.',
                            'visible' => true,
                            'sort' => 25,
                        ],
                    ],
                ],
                'shop' => [
                    'sections' => [
                        'hero' => [
                            'label' => 'Bandeau boutique',
                            'title' => 'Bonjour, Admin',
                            'description' => 'Votre activité et les éléments à traiter, en un coup d’œil.',
                            'visible' => true,
                            'sort' => 10,
                        ],
                        'metrics' => [
                            'label' => 'Indicateurs boutique',
                            'title' => 'Vue d’ensemble',
                            'description' => 'Les principaux chiffres de la boutique ce mois-ci.',
                            'visible' => true,
                            'sort' => 20,
                        ],
                        'sales_chart' => [
                            'label' => 'Graphique des ventes',
                            'title' => 'Évolution des ventes',
                            'description' => 'Revenus des commandes terminées, par mois de création.',
                            'visible' => true,
                            'sort' => 30,
                        ],
                        'recent_orders' => [
                            'label' => 'Commandes récentes',
                            'title' => 'Commandes récentes',
                            'description' => 'Les dernières commandes enregistrées dans la boutique.',
                            'visible' => true,
                            'sort' => 40,
                        ],
                        'catalog' => [
                            'label' => 'Accès au catalogue',
                            'title' => 'Catalogue',
                            'description' => 'Accédez à la gestion des articles publiés et des brouillons.',
                            'visible' => true,
                            'sort' => 50,
                        ],
                    ],
                ],
                'hr' => [
                    'sections' => [
                        'notice' => [
                            'label' => 'Information RH',
                            'title' => 'Périmètre des données',
                            'description' => 'Ces chiffres sont calculés à partir des comptes utilisateurs existants. L’application ne contient pas encore de dossiers salariés distincts.',
                            'visible' => true,
                            'sort' => 10,
                        ],
                        'metrics' => [
                            'label' => 'Indicateurs RH',
                            'title' => 'Vue d’ensemble des comptes',
                            'description' => 'Effectifs des comptes actuellement enregistrés.',
                            'visible' => true,
                            'sort' => 20,
                        ],
                        'recent_accounts' => [
                            'label' => 'Comptes récemment créés',
                            'title' => 'Comptes récemment créés',
                            'description' => 'Les six derniers comptes utilisateurs enregistrés.',
                            'visible' => true,
                            'sort' => 30,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        if ($this->settings === null) {
            $storedSettings = self::isAvailable()
                ? (DashboardSetting::query()->find(1)?->settings ?? [])
                : [];
            $this->settings = self::mergeKnownSettings(self::defaults(), $storedSettings);
            $this->settings['menus']['accounts']['visible'] = false;
        }

        return $this->settings;
    }

    public static function isAvailable(): bool
    {
        return Schema::hasTable('dashboard_settings');
    }

    /**
     * @return array<string, mixed>
     */
    public function theme(): array
    {
        return $this->all()['theme'];
    }

    /**
     * @return array{label: string, visible: bool, sort: int}
     */
    public function menu(string $key): array
    {
        return $this->all()['menus'][$key] ?? ['label' => $key, 'visible' => true, 'sort' => 0];
    }

    public function menuIsVisible(string $key): bool
    {
        if ($key === 'accounts') {
            return false;
        }

        return in_array($key, ['appearance', 'public_home'], true)
            || (bool) ($this->menu($key)['visible'] ?? true);
    }

    public function groupLabel(string|UnitEnum|null $default): string|UnitEnum|null
    {
        if (! is_string($default)) {
            return $default;
        }

        $key = array_search($default, self::defaultGroups(), true);

        return is_string($key) ? ($this->all()['groups'][$key] ?? $default) : $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboard(string $key): array
    {
        return $this->all()['dashboards'][$key] ?? ['sections' => []];
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    public function save(array $settings): void
    {
        if (! self::isAvailable()) {
            throw new RuntimeException('Exécutez php artisan migrate avant d’enregistrer la personnalisation du tableau de bord.');
        }

        $this->settings = self::mergeKnownSettings(self::defaults(), $settings);
        $this->settings['menus']['accounts']['visible'] = false;

        DashboardSetting::query()->updateOrCreate(
            ['id' => 1],
            ['settings' => $this->settings],
        );
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    private static function mergeKnownSettings(array $defaults, array $settings): array
    {
        $merged = [];

        foreach ($defaults as $key => $default) {
            $value = $settings[$key] ?? null;

            $merged[$key] = is_array($default) && is_array($value)
                ? self::mergeKnownSettings($default, $value)
                : ($value ?? $default);
        }

        return $merged;
    }

    /**
     * @return array<string, string>
     */
    private static function defaultGroups(): array
    {
        return [
            'dashboards' => 'Tableaux de bord',
            'withdrawals' => 'Retraits',
            'sales' => 'Ventes',
            'catalog' => 'Catalogue',
            'communication' => 'Communication',
            'management' => 'Gestion',
        ];
    }
}
