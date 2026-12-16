<x-filament-panels::page>
    @php $sections = $dashboardAppearance; @endphp

    <div class="grid auto-rows-min grid-cols-1 gap-6 lg:grid-cols-2">
        @if ($sections['hero']['visible'])
            <section
                class="relative isolate flex flex-col gap-5 overflow-hidden rounded-2xl bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 px-6 py-8 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-10 lg:col-span-2"
                style="order: {{ $sections['hero']['sort'] }}"
            >
                <div class="absolute -right-12 -top-16 size-56 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/4 size-48 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-2">
                    <h2 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                        {{ str_replace('{nom}', auth()->user()?->nom ?? auth()->user()?->name ?? 'administrateur', $sections['hero']['title']) }}
                    </h2>
                    <p class="max-w-2xl text-sm text-primary-100 sm:text-base">{{ $sections['hero']['description'] }}</p>
                </div>

                <div class="relative flex flex-wrap items-center gap-3">
                    <x-filament::button :href="$ordersUrl" color="gray" icon="heroicon-o-shopping-bag" tag="a">
                        Commandes
                    </x-filament::button>
                    <x-filament::button :href="$messagesUrl" color="gray" icon="heroicon-o-chat-bubble-left-right" tag="a">
                        Messages
                    </x-filament::button>
                    @if ($isAdmin)
                        <x-filament::button :href="$aiResponseRulesUrl" color="gray" icon="heroicon-o-adjustments-horizontal" tag="a">
                            Configurer l’IA
                        </x-filament::button>
                    @endif
                </div>
            </section>
        @endif

        @if ($sections['metrics']['visible'])
            <div class="lg:col-span-2" style="order: {{ $sections['metrics']['sort'] }}">
                <x-filament::section
                    :heading="$sections['metrics']['title']"
                    :description="$sections['metrics']['description']"
                >
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @php($i = 0)
                        <a href="{{ $ordersUrl }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Commandes enregistrées</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($orderCount, 0, ',', ' ') }}</span>
                        </a>

                        <a href="{{ \App\Filament\Resources\Articles\ArticleResource::getUrl() }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Articles publiés</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($publishedArticleCount, 0, ',', ' ') }}</span>
                        </a>

                        <a href="{{ \App\Filament\Resources\Articles\ArticleResource::getUrl() }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Brouillons à vérifier</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($draftArticleCount, 0, ',', ' ') }}</span>
                        </a>

                        <a href="{{ $ordersUrl }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Commandes à traiter</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($ordersToProcess, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">En attente ou en préparation</span>
                        </a>

                        <a href="{{ $messagesUrl }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Messages à traiter</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($messagesToHandle, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($failedMessages, 0, ',', ' ') }} réponse(s) en échec</span>
                        </a>

                        @if ($isAdmin)
                            <a href="{{ $ordersUrl }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Commandes terminées créées ce mois-ci</span>
                                <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($revenueThisMonth, 0, ',', ' ') }} FCFA</span>
                            </a>

                            <a href="{{ \App\Filament\Pages\Comptes::getUrl() }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Comptes utilisateurs</span>
                                <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($accountCount, 0, ',', ' ') }}</span>
                            </a>

                            <a href="{{ $aiResponseRulesUrl }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Règles de réponse IA actives</span>
                                <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($activeAiResponseRuleCount, 0, ',', ' ') }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Configurer les types de questions et les consignes</span>
                            </a>

                            <a href="{{ \App\Filament\Resources\Withdrawals\WithdrawalResource::getUrl() }}" class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 animate-slide" style="--delay: {{ $i++ * 100 }}ms">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Retraits en attente</span>
                                <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($pendingWithdrawals, 0, ',', ' ') }}</span>
                            </a>
                        @endif
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($isAdmin && $sections['revenue']['visible'])
            <div class="lg:col-span-2" style="order: {{ $sections['revenue']['sort'] }}">
                <x-filament::section
                    :heading="$sections['revenue']['title']"
                    :description="$sections['revenue']['description']"
                >
                    <div class="grid grid-cols-2 items-end gap-4 sm:grid-cols-3 lg:grid-cols-6">
                        @foreach ($revenueTrend as $month)
                            <div class="flex flex-col items-center gap-2 animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                <span class="text-center text-xs text-gray-500 dark:text-gray-400">{{ number_format($month['total'], 0, ',', ' ') }} FCFA</span>
                                <div class="flex h-36 w-full items-end rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
                                    <div
                                        class="w-full rounded-md bg-primary-500 transition-all"
                                        style="height: {{ $month['percentage'] }}%"
                                        role="img"
                                        aria-label="Revenu {{ $month['label'] }}"
                                    ></div>
                                </div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $month['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['orders_status']['visible'])
            <div style="order: {{ $sections['orders_status']['sort'] }}">
                <x-filament::section
                    :heading="$sections['orders_status']['title']"
                    :description="$sections['orders_status']['description']"
                >
                    <div class="flex flex-col gap-3">
                        @foreach (['pending' => 'En attente', 'processing' => 'En préparation', 'shipped' => 'Expédiées', 'completed' => 'Terminées', 'cancelled' => 'Annulées'] as $status => $label)
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-b-0 last:pb-0 dark:border-gray-800 animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
                                <span class="rounded-full bg-primary-50 px-3 py-1 text-sm font-semibold text-primary-800 dark:bg-primary-950 dark:text-primary-200">
                                    {{ number_format($ordersByStatus->get($status, 0), 0, ',', ' ') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['messages']['visible'])
            <div style="order: {{ $sections['messages']['sort'] }}">
                <x-filament::section
                    :heading="$sections['messages']['title']"
                    :description="$sections['messages']['description']"
                >
                    <div class="flex flex-col gap-4">
                        @forelse ($recentMessages as $message)
                            <a href="{{ $messagesUrl }}" class="flex flex-col gap-1 border-b border-gray-100 pb-4 last:border-b-0 last:pb-0 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-gray-950 dark:text-white">
                                        {{ $message->sender_name ?: 'Client' }}
                                        @if (filled($message->subject))
                                            <span class="font-normal text-gray-500 dark:text-gray-400">— {{ $message->subject }}</span>
                                        @endif
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $message->created_at?->format('d/m/Y H:i') }}</p>
                                </div>
                                <span @class([
                                    'w-fit rounded-full px-2.5 py-1 text-xs font-medium',
                                    'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' => $message->status === \App\Models\Message::STATUS_FAILED,
                                    'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300' => $message->status === \App\Models\Message::STATUS_PENDING,
                                ])>
                                    {{ $message->status === \App\Models\Message::STATUS_FAILED ? 'Échec' : 'En attente' }}
                                </span>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucun message en attente ou en échec.</p>
                        @endforelse
                    </div>

                    <x-slot name="footer">
                        <x-filament::button :href="$messagesUrl" color="gray" icon="heroicon-o-chat-bubble-left-right" tag="a">
                            Ouvrir les messages
                        </x-filament::button>
                    </x-slot>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['recent_orders']['visible'])
            <div style="order: {{ $sections['recent_orders']['sort'] }}">
                <x-filament::section
                    :heading="$sections['recent_orders']['title']"
                    :description="$sections['recent_orders']['description']"
                >
                    <div class="flex flex-col gap-4">
                        @forelse ($recentOrders as $order)
                            <a href="{{ $ordersUrl }}" class="flex flex-col gap-1 border-b border-gray-100 pb-4 last:border-b-0 last:pb-0 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                <div>
                                    <p class="font-medium text-gray-950 dark:text-white">{{ $order->order_number }} · {{ $order->customer_name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if ($isAdmin)
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA</span>
                                    @endif
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $orderStatusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucune commande enregistrée.</p>
                        @endforelse
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['drafts']['visible'])
            <div style="order: {{ $sections['drafts']['sort'] }}">
                <x-filament::section
                    :heading="$sections['drafts']['title']"
                    :description="$sections['drafts']['description']"
                >
                    <div class="flex flex-col gap-4">
                        @forelse ($recentDraftArticles as $article)
                            <a href="{{ \App\Filament\Resources\Articles\ArticleResource::getUrl() }}" class="flex flex-col gap-1 border-b border-gray-100 pb-4 last:border-b-0 last:pb-0 dark:border-gray-800 animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                <p class="font-medium text-gray-950 dark:text-white">{{ $article->title }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $article->created_at?->format('d/m/Y H:i') }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucun brouillon à vérifier.</p>
                        @endforelse
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['featured_articles']['visible'] ?? false)
            <div style="order: {{ $sections['featured_articles']['sort'] }}">
                <x-filament::section
                    :heading="$sections['featured_articles']['title']"
                    :description="$sections['featured_articles']['description']"
                >
                    <div class="flex flex-col gap-4">
                        @forelse ($recentPublishedArticles as $article)
                            <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 pb-4 last:border-b-0 last:pb-0 dark:border-gray-800 animate-slide" style="--delay: {{ $loop->index * 100 }}ms">
                                @if ($article->coverUrl())
                                    <img src="{{ $article->coverUrl() }}" alt="{{ $article->title }}" class="h-16 w-20 rounded-lg object-cover">
                                @else
                                    <div class="flex h-16 w-20 items-center justify-center rounded-lg bg-[#ECE7DD] text-[10px] uppercase tracking-wider text-[#6E685F] dark:bg-white/10 dark:text-gray-400">
                                        Sans photo
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <a href="{{ $articlesUrl }}" class="flex flex-wrap items-center gap-2">
                                        <p class="font-medium text-gray-950 dark:text-white">{{ $article->title }}</p>
                                        @if ($article->is_featured)
                                            <span class="rounded-full bg-[#D4AF7C]/20 px-2.5 py-1 text-xs font-medium text-[#97764C] dark:text-[#E3C695]">À la une</span>
                                        @endif
                                    </a>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $article->category?->name }}
                                        @if ($article->published_at)
                                            · Publié le {{ $article->published_at->format('d/m/Y') }}
                                        @endif
                                    </p>
                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        <input
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp"
                                            wire:model="articlePhotoUploads.{{ $article->getKey() }}"
                                            aria-label="Nouvelle photo pour {{ $article->title }}"
                                            class="text-xs text-gray-700 file:mr-2 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 dark:text-gray-300 dark:file:bg-white/10"
                                        >
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="gray"
                                            wire:click="updateArticlePhoto({{ $article->getKey() }})"
                                            :disabled="empty($articlePhotoUploads[$article->getKey()] ?? null)"
                                        >
                                            Changer la photo
                                        </x-filament::button>
                                    </div>
                                    @error("articlePhotoUploads.{$article->getKey()}")
                                        <span class="text-sm text-danger-600">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucun article publié pour le moment.</p>
                        @endforelse
                    </div>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
