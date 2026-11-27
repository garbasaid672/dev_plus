<!-- La page du dashbord de la boutique -->
<x-filament-panels::page> 
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
        <p class="text-sm font-medium text-blue-100">Commandes ce mois-ci</p>
        <p class="mt-2 text-3xl font-semibold text-white">
            {{ number_format($ordersThisMonth, 0, ',', ' ') }}
        </p> 
    </x-filament::section> 

    <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
        <p class="text-sm font-medium text-blue-100">Revenus confirmés ce mois-ci</p>
        <p class="mt-2 text-3xl font-semibold text-white">
            {{ number_format($revenueThisMonth, 0, ',', ' ') }} FCFA
        </p>
        <p class="mt-1 text-sm text-blue-100">Commandes terminées</p>
    </x-filament::section> 

    <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
        <p class="text-sm font-medium text-blue-100">À traiter</p>
        <p class="mt-2 text-3xl font-semibold text-white">
            {{ number_format($ordersToProcess, 0, ',', ' ') }}
        </p>
        <p class="mt-1 text-sm text-blue-100">En attente ou en préparation</p>
    </x-filament::section>

    <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
        <p class="text-sm font-medium text-blue-100">Articles publiés</p>
        <p class="mt-2 text-3xl font-semibold text-white">
            {{ number_format($publishedArticles, 0, ',', ' ') }}
        </p>
    </x-filament::section>
</div>

    <x-filament::section heading="Commandes récentes" description="Les six dernières commandes enregistrées.">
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
                        <span class="font-medium text-gray-950 dark:text-white">
                            {{ number_format((float) $order->total_amount, 0, ',', ' ') }} FCFA
                        </span>
                        <x-filament::badge :color="$statusColor">{{ $statusLabel }}</x-filament::badge>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">Aucune commande n’a encore été enregistrée.</p>
            @endforelse
        </div>

        <div class="mt-5">
            <x-filament::button :href="$ordersUrl" color="gray" icon="heroicon-o-arrow-right" tag="a">
                Gérer les commandes
            </x-filament::button>
        </div>
    </x-filament::section>

    <x-filament::section heading="Catalogue" description="Accédez à la gestion des articles publiés et des brouillons.">
        <x-filament::button :href="$articlesUrl" color="gray" icon="heroicon-o-newspaper" tag="a">
            Gérer les articles
        </x-filament::button>
    </x-filament::section>
</x-filament-panels::page>
