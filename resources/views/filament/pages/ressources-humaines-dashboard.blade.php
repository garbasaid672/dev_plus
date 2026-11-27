<!--La page d'accueil du dashbord de l'administrateur des ressources humaines -->
<x-filament-panels::page>
    <x-filament::section>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            Ces chiffres sont calculés à partir des comptes utilisateurs existants. L’application ne contient pas encore de dossiers salariés distincts.
        </p>
    </x-filament::section>

    <div class="grid gap-4 md:grid-cols-3">
        <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
            <p class="text-sm font-medium text-blue-100">Comptes utilisateurs</p>
            <p class="mt-2 text-3xl font-semibold text-white">
                {{ number_format($accountCount, 0, ',', ' ') }}
            </p>
            <p class="mt-1 text-sm text-blue-100">Comptes présents dans l’administration</p>
        </x-filament::section> 

        <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
            <p class="text-sm font-medium text-blue-100">Nouveaux comptes ce mois-ci</p>
            <p class="mt-2 text-3xl font-semibold text-white">
                {{ number_format($accountsCreatedThisMonth, 0, ',', ' ') }}
            </p>
        </x-filament::section>

        <x-filament::section class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700">
            <p class="text-sm font-medium text-blue-100">Téléphones renseignés</p>
            <p class="mt-2 text-3xl font-semibold text-white">
                {{ number_format($accountsWithPhone, 0, ',', ' ') }}
            </p>
            <p class="mt-1 text-sm text-blue-100">Coordonnées disponibles sur les comptes</p>
        </x-filament::section>
    </div>

    <x-filament::section heading="Comptes récemment créés" description="Les six derniers comptes utilisateurs enregistrés.">
        <div class="flex flex-col gap-4">
            @forelse ($recentAccounts as $account)
                <div class="flex flex-col gap-1 border-b border-gray-200 pb-4 last:border-b-0 last:pb-0 dark:border-gray-700 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-1">
                        <p class="font-medium text-gray-950 dark:text-white">{{ $account->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $account->email }}</p>
                        @if (filled($account->phone_number))
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $account->phone_number }}</p>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $account->created_at?->format('d/m/Y') }}
                    </p>
                </div>
            @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">Aucun compte utilisateur n’a encore été créé.</p>
            @endforelse
        </div>

        <div class="mt-5">
            <x-filament::button :href="$accountsUrl" color="gray" icon="heroicon-o-user-group" tag="a">
                Gérer les comptes
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-panels::page>
