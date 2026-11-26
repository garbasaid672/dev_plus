<x-filament-panels::page>
    <x-filament::section>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-2">
                <h2 class="text-2xl font-semibold text-gray-950 dark:text-white">
                    Bienvenue, {{ $userName }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Retrouvez ici les principaux chiffres et les espaces de gestion de DEV_PLUS.
                </p>
            </div>
            <x-filament::button :href="\App\Filament\Pages\BoutiqueDashboard::getUrl()" icon="heroicon-o-shopping-bag">
                Ouvrir la boutique
            </x-filament::button>
        </div>
    </x-filament::section>

    <div class="grid gap-4 md:grid-cols-3">
        <x-filament::section>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Commandes enregistrées</p>
            <p class="mt-2 text-3xl font-semibold text-gray-950 dark:text-white">
                {{ number_format($orderCount, 0, ',', ' ') }}
            </p>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tous statuts confondus</p>
        </x-filament::section>

        <x-filament::section>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Articles publiés</p>
            <p class="mt-2 text-3xl font-semibold text-gray-950 dark:text-white">
                {{ number_format($publishedArticleCount, 0, ',', ' ') }}
            </p>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Contenus visibles dans le catalogue</p>
        </x-filament::section>

        <x-filament::section>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Comptes utilisateurs</p>
            <p class="mt-2 text-3xl font-semibold text-gray-950 dark:text-white">
                {{ number_format($accountCount, 0, ',', ' ') }}
            </p>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Comptes enregistrés dans l’application</p>
        </x-filament::section>
    </div>

    <x-filament::section heading="Accès rapides" description="Choisissez l’espace à consulter.">
        <div class="flex flex-wrap gap-3">
            <x-filament::button :href="\App\Filament\Pages\BoutiqueDashboard::getUrl()" icon="heroicon-o-chart-bar">
                Tableau de bord boutique
            </x-filament::button>
            <x-filament::button
                :href="\App\Filament\Pages\RessourcesHumainesDashboard::getUrl()"
                color="gray"
                icon="heroicon-o-user-group"
            >
                Tableau de bord RH
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-panels::page>
