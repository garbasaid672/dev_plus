<x-filament-panels::page>
    @php
        $sections = $dashboardAppearance;
        $sectionDelays = collect($sections)
            ->filter(fn (array $section): bool => (bool) $section['visible'])
            ->sortBy('sort')
            ->keys()
            ->values()
            ->mapWithKeys(fn (string $key, int $index): array => [$key => $index * 90])
            ->all();
    @endphp

    <div class="grid auto-rows-min grid-cols-1 gap-6 lg:grid-cols-2">
        @if ($sections['notice']['visible'])
            <section
                class="flex flex-col gap-2 rounded-2xl border border-primary-200 bg-primary-50 p-5 dark:border-primary-900 dark:bg-primary-950 lg:col-span-2 animate-slide"
                style="order: {{ $sections['notice']['sort'] }}; --delay: {{ $sectionDelays['notice'] ?? 0 }}ms"
            >
                <h2 class="font-semibold text-primary-950 dark:text-primary-100">{{ $sections['notice']['title'] }}</h2>
                <p class="text-sm leading-6 text-primary-900 dark:text-primary-200">{{ $sections['notice']['description'] }}</p>
            </section>
        @endif

        @if ($sections['metrics']['visible'])
            <div class="lg:col-span-2 animate-slide" style="order: {{ $sections['metrics']['sort'] }}; --delay: {{ $sectionDelays['metrics'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['metrics']['title']"
                    :description="$sections['metrics']['description']"
                >
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                        <article class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Comptes utilisateurs</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($accountCount, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Comptes présents dans l’administration</span>
                        </article>

                        <article class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Administrateurs</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($adminAccountCount, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Accès complet à l’administration</span>
                        </article>

                        <article class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Assistants</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($assistantAccountCount, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Comptes assistant et superviseur</span>
                        </article>

                        <article class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Nouveaux ce mois-ci</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($accountsCreatedThisMonth, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Comptes créés depuis le début du mois</span>
                        </article>

                        <article class="flex flex-col gap-2 rounded-xl bg-white p-5 shadow-sm dark:bg-gray-900">
                            <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Téléphones renseignés</span>
                            <span class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ number_format($accountsWithPhone, 0, ',', ' ') }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Coordonnées disponibles</span>
                        </article>
                    </div>
                </x-filament::section>
            </div>
        @endif

        @if ($sections['recent_accounts']['visible'])
            <div class="lg:col-span-2 animate-slide" style="order: {{ $sections['recent_accounts']['sort'] }}; --delay: {{ $sectionDelays['recent_accounts'] ?? 0 }}ms">
                <x-filament::section
                    :heading="$sections['recent_accounts']['title']"
                    :description="$sections['recent_accounts']['description']"
                >
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @forelse ($recentAccounts as $account)
                            <article class="flex min-w-0 flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-700 dark:bg-primary-900 dark:text-primary-200">
                                        {{ str($account->name)->substr(0, 1)->upper() }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $account->name }}</p>
                                        <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $account->email }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ match ($account->role) {
                                            \App\Models\User::ROLE_ADMIN => 'Administrateur',
                                            \App\Models\User::ROLE_ASSISTANT, \App\Models\User::ROLE_SUPERVISOR => 'Assistant',
                                            default => ucfirst($account->role ?? 'Compte'),
                                        } }}
                                    </span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $account->created_at?->format('d/m/Y') }}
                                    </span>
                                </div>

                                @if (filled($account->phone_number))
                                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ $account->phone_number }}</p>
                                @endif
                            </article>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Aucun compte utilisateur n’a encore été créé.</p>
                        @endforelse
                    </div>

                    <x-slot name="footer">
                        <x-filament::button :href="$accountsUrl" color="gray" icon="heroicon-o-user-group" tag="a">
                            Gérer les comptes
                        </x-filament::button>
                    </x-slot>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
