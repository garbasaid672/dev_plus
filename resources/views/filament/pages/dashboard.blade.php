<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 px-6 py-8 text-white shadow-lg sm:px-8 sm:py-10">
            <div class="absolute -right-12 -top-16 size-56 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-24 right-1/4 size-48 rounded-full bg-indigo-300/20 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col gap-3">
                    <span class="w-fit rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wider text-blue-50">
                        ESPACE ADMINISTRATEUR
                    </span>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                            Bonjour, {{ $userName }}
                        </h2>
                        <p class="text-sm text-blue-100 sm:text-base">
                            Votre activité, en un coup d’œil.
                        </p>
                    </div>
                </div>

                <x-filament::button
                    :href="\App\Filament\Resources\Articles\ArticleResource::getUrl()"
                    color="warning"
                    icon="heroicon-o-newspaper"
                    tag="a"
                >
                    Gérer les articles
                </x-filament::button>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-3">
            <a
                href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl() }}"
                class="group rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 dark:bg-gray-900 dark:ring-white/10"
            >
                <div class="flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Commandes enregistrées</span>
                        <span class="size-2.5 rounded-full bg-blue-500"></span>
                    </div>
                    <p class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">
                        {{ number_format($orderCount, 0, ',', ' ') }}
                    </p>
                    <span class="text-sm font-medium text-primary-600 group-hover:underline dark:text-primary-400">
                        Consulter les commandes
                    </span>
                </div>
            </a>

            <a
                href="{{ \App\Filament\Resources\Articles\ArticleResource::getUrl() }}"
                class="group rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 dark:bg-gray-900 dark:ring-white/10"
            >
                <div class="flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Articles publiés</span>
                        <span class="size-2.5 rounded-full bg-emerald-500"></span>
                    </div>
                    <p class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">
                        {{ number_format($publishedArticleCount, 0, ',', ' ') }}
                    </p>
                    <span class="text-sm font-medium text-primary-600 group-hover:underline dark:text-primary-400">
                        Consulter le catalogue
                    </span>
                </div>
            </a>

            <a
                href="{{ \App\Filament\Pages\Comptes::getUrl() }}"
                class="group rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 dark:bg-gray-900 dark:ring-white/10"
            >
                <div class="flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Comptes utilisateurs</span>
                        <span class="size-2.5 rounded-full bg-violet-500"></span>
                    </div>
                    <p class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">
                        {{ number_format($accountCount, 0, ',', ' ') }}
                    </p>
                    <span class="text-sm font-medium text-primary-600 group-hover:underline dark:text-primary-400">
                        Gérer les comptes
                    </span>
                </div>
            </a>
        </div>

        <section class="flex flex-col gap-4">
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white">Vos espaces de travail</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Accédez directement aux tableaux de bord.
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <a
                    href="{{ \App\Filament\Pages\BoutiqueDashboard::getUrl() }}"
                    class="group flex items-center justify-between gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 dark:bg-gray-900 dark:ring-white/10"
                >
                    <div class="flex items-center gap-4">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700 dark:bg-blue-400/10 dark:text-blue-300">
                            BT
                        </span>
                        <div class="flex flex-col gap-1">
                            <span class="font-semibold text-gray-950 dark:text-white">Tableau de bord boutique</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Ventes, commandes et catalogue</span>
                        </div>
                    </div>
                    <span aria-hidden="true" class="text-lg text-gray-400 transition group-hover:translate-x-1 group-hover:text-primary-600 dark:group-hover:text-primary-400">→</span>
                </a>

                <a
                    href="{{ \App\Filament\Pages\RessourcesHumainesDashboard::getUrl() }}"
                    class="group flex items-center justify-between gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 dark:bg-gray-900 dark:ring-white/10"
                >
                    <div class="flex items-center gap-4">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-violet-50 text-sm font-bold text-violet-700 dark:bg-violet-400/10 dark:text-violet-300">
                            RH
                        </span>
                        <div class="flex flex-col gap-1">
                            <span class="font-semibold text-gray-950 dark:text-white">Tableau de bord RH</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Comptes et coordonnées</span>
                        </div>
                    </div>
                    <span aria-hidden="true" class="text-lg text-gray-400 transition group-hover:translate-x-1 group-hover:text-primary-600 dark:group-hover:text-primary-400">→</span>
                </a>
            </div>
        </section>
    </div>
</x-filament-panels::page>
