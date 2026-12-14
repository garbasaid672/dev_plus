<x-filament-panels::page>
    @php
        $sections = $dashboardAppearance;
        $sectionDelays = collect($sections)
            ->filter(fn (array $section, string $key): bool => (bool) $section['visible']
                && ($key !== 'sales_chart' || $isAdmin))
            ->sortBy('sort')
            ->keys()
            ->values()
            ->mapWithKeys(fn (string $key, int $index): array => [$key => $index * 90])
            ->all();
    @endphp

    <div class="grid auto-rows-min grid-cols-1 gap-6 lg:grid-cols-2">
        @if ($sections['hero']['visible'])
            <section
                class="relative isolate flex flex-col gap-6 overflow-hidden rounded-2xl bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 px-6 py-8 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-10 lg:col-span-2 animate-slide"
                @style([
                    'order' => $sections['hero']['sort'],
                    '--delay' => ($sectionDelays['hero'] ?? 0) . 'ms',
                ])
            >
                <div class="absolute -right-12 -top-16 size-56 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/4 size-48 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-3">
                    <span class="w-fit rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wider text-primary-100">
                        ESPACE BOUTIQUE
                    </span>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                            {{ str_replace('{nom}', auth()->user()?->nom ?? auth()->user()?->name ?? 'administrateur', $sections['hero']['title']) }}
                        </h2>
                        <p class="text-sm text-primary-100 sm:text-base">
                            {{ $sections['hero']['description'] }}
                        </p>
                    </div>
                </div>

                <div class="relative flex flex-wrap items-center gap-3">
                    <x-filament::button
                        :href="\App\Filament\Resources\Articles\ArticleResource::getUrl()"
                        color="gray"
                        icon="heroicon-o-newspaper"
                        tag="a"
                    >
                        Articles
                    </x-filament::button>
                    <x-filament::button
                        :href="$ordersUrl"
                        color="gray"
                        icon="heroicon-o-shopping-bag"
                        tag="a"
                    >
                        Commandes
                    </x-filament::button>
                    @if (auth()->user()?->isAdmin())
                        <x-filament::button
                            :href="\App\Filament\Resources\AiResponseRules\AiResponseRuleResource::getUrl()"
                            color="gray"
                            icon="heroicon-o-adjustments-horizontal"
                            tag="a"
                        >
                            Configurer l’IA
                        </x-filament::button>
                    @endif
                </div>
            </section>
        @endif

        @if ($sections['metrics']['visible'])
            <div class="lg:col-span-2 animate-slide" style="order: {{ $sections['metrics']['sort'] }}; --delay: {{ $sectionDelays['metrics'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['metrics']['title']"
                    :description="$sections['metrics']['description']"
                >
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Commandes ce mois-ci</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($ordersThisMonth, 0, ',', ' ') }}</span>
                        </div>

                        @if ($isAdmin)
                            <div class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Revenus confirmés ce mois-ci</span>
                                <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($revenueThisMonth, 0, ',', ' ') }} FCFA</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Commandes terminées</span>
                            </div>
                        @endif

                        <div class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">À traiter</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($ordersToProcess, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">En attente ou en préparation</span>
                        </div>

                        <div class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Articles publiés</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($publishedArticles, 0, ',', ' ') }}</span>
                        </div>
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($isAdmin && $sections['sales_chart']['visible'])
            <div class="lg:col-span-2 animate-slide" style="order: {{ $sections['sales_chart']['sort'] }}; --delay: {{ $sectionDelays['sales_chart'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['sales_chart']['title']"
                    :description="$sections['sales_chart']['description']"
                >
                    <div class="flex flex-col gap-4">
                        <svg
                            viewBox="0 0 600 230"
                            class="h-64 w-full overflow-visible text-primary-500"
                            role="img"
                            aria-label="Graphique des revenus mensuels des commandes terminées"
                        >
                            <line x1="40" y1="45" x2="560" y2="45" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="1" />
                            <line x1="40" y1="95" x2="560" y2="95" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="1" />
                            <line x1="40" y1="145" x2="560" y2="145" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="1" />
                            <line x1="40" y1="190" x2="560" y2="190" class="stroke-gray-300 dark:stroke-gray-600" stroke-width="1" />
                            <polyline
                                points="{{ collect($salesTrend)->map(fn (array $point): string => $point['x'].','.$point['y'])->implode(' ') }}"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="4"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            @foreach ($salesTrend as $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6" fill="currentColor">
                                    <title>{{ $point['label'] }} : {{ number_format($point['revenue'], 0, ',', ' ') }} FCFA</title>
                                </circle>
                                <text
                                    x="{{ $point['x'] }}"
                                    y="220"
                                    text-anchor="middle"
                                    class="fill-gray-500 dark:fill-gray-400"
                                    font-size="12"
                                >{{ $point['label'] }}</text>
                            @endforeach
                        </svg>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                            @foreach ($salesTrend as $month)
                                <div class="flex flex-col gap-1 rounded-lg bg-gray-50 p-3 dark:bg-gray-800">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $month['label'] }}</span>
                                    <span class="text-sm font-semibold text-gray-950 dark:text-white">{{ number_format($month['revenue'], 0, ',', ' ') }} FCFA</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($month['orders'], 0, ',', ' ') }} commande(s)</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['recent_orders']['visible'])
            <div class="lg:col-span-2 animate-slide" style="order: {{ $sections['recent_orders']['sort'] }}; --delay: {{ $sectionDelays['recent_orders'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['recent_orders']['title']"
                    :description="$sections['recent_orders']['description']"
                >
                    <div class="flex flex-col gap-4">
                        @forelse ($recentOrders as $order)
                            @php
                                $statusLabel = match ($order->status) {
                                    'pending' => 'En attente',
                                    'processing' => 'En préparation',
                                    'shipped' => 'Expédiée',
                                    'completed' => 'Terminée',
                                    'cancelled' => 'Annulée',
                                    default => ucfirst($order->status),
                                };
                                $statusColor = match ($order->status) {
                                    'completed', 'shipped' => 'success',
                                    'cancelled' => 'danger',
                                    'processing' => 'warning',
                                    default => 'gray',
                                };
                            @endphp

                            <div class="flex flex-col gap-2 border-b border-gray-200 pb-4 last:border-b-0 last:pb-0 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-col gap-1">
                                    <p class="font-medium text-gray-950 dark:text-white">
                                        {{ $order->order_number }} · {{ $order->customer_name }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $order->created_at?->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if ($isAdmin)
                                        <span class="font-medium text-gray-950 dark:text-white">
                                            {{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA
                                        </span>
                                    @endif
                                    <x-filament::badge :color="$statusColor">{{ $statusLabel }}</x-filament::badge>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucune commande n’a encore été enregistrée.</p>
                        @endforelse
                    </div>

                    <x-slot name="footer">
                        <x-filament::button :href="$ordersUrl" color="gray" icon="heroicon-o-arrow-right" tag="a">
                            Gérer les commandes
                        </x-filament::button>
                    </x-slot>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['catalog']['visible'])
            <div class="animate-slide" style="order: {{ $sections['catalog']['sort'] }}; --delay: {{ $sectionDelays['catalog'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['catalog']['title']"
                    :description="$sections['catalog']['description']"
                >
                    <x-filament::button
                        :href="\App\Filament\Resources\Articles\ArticleResource::getUrl()"
                        color="gray"
                        icon="heroicon-o-newspaper"
                        tag="a"
                    >
                        Gérer les articles
                    </x-filament::button>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
