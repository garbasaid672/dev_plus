<x-filament-panels::page>
    <form wire:submit="save" class="flex flex-col gap-6">
        <x-filament::section
            heading="Identité et apparence"
            description="Ces réglages s’appliquent à l’ensemble de l’administration."
            collapsible
            collapsed
        >
            <div class="grid gap-5 md:grid-cols-2">
                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-gray-950 dark:text-white">Nom affiché</span>
                    <input
                        type="text"
                        wire:model="data.brand_name"
                        maxlength="80"
                        class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                    @error('data.brand_name')
                        <span class="text-sm text-danger-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-gray-950 dark:text-white">Emplacement des menus</span>
                    <select
                        wire:model="data.navigation_position"
                        class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="sidebar">Menu latéral</option>
                        <option value="top">Menu supérieur</option>
                    </select>
                </label>

                @foreach ([
                    'primary_color' => 'Couleur principale',
                    'sidebar_color' => 'Fond du menu latéral',
                    'sidebar_accent_color' => 'Couleur de sélection du menu',
                    'content_background_color' => 'Fond des pages',
                ] as $colorKey => $colorLabel)
                    <label class="flex items-center gap-3">
                        <input
                            type="color"
                            wire:model="data.theme.{{ $colorKey }}"
                            class="size-11 cursor-pointer rounded-lg border border-gray-300 bg-white p-1 dark:border-gray-700 dark:bg-gray-900"
                        >
                        <span class="flex flex-col gap-1">
                            <span class="text-sm font-medium text-gray-950 dark:text-white">{{ $colorLabel }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $data['theme'][$colorKey] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

        </x-filament::section>

        <x-filament::section
            heading="Menus de navigation"
            description="Renommez les liens, modifiez leur ordre ou masquez ceux qui ne sont pas utiles. Masquer un lien ne modifie pas les autorisations d’accès."
            collapsible
            collapsed
        >
            <div class="flex flex-col gap-4">
                @foreach ($data['menus'] as $menuKey => $menu)
                    <div class="grid gap-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700 md:grid-cols-[minmax(0,1fr)_auto_8rem] md:items-end">
                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-950 dark:text-white">{{ $menu['label'] }}</span>
                            <input
                                type="text"
                                wire:model="data.menus.{{ $menuKey }}.label"
                                maxlength="60"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                        </label>

                        <label class="flex items-center gap-2 pb-2">
                            <input
                                type="checkbox"
                                wire:model="data.menus.{{ $menuKey }}.visible"
                                @disabled(in_array($menuKey, ['accounts', 'appearance'], true))
                                class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                            >
                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                {{ $menuKey === 'accounts' ? 'Toujours masqué' : ($menuKey === 'appearance' ? 'Toujours visible' : 'Afficher') }}
                            </span>
                        </label>

                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-950 dark:text-white">Ordre</span>
                            <input
                                type="number"
                                min="0"
                                max="999"
                                wire:model="data.menus.{{ $menuKey }}.sort"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                        </label>
                    </div>
                @endforeach
            </div>
        </x-filament::section>

        <x-filament::section
            heading="Groupes de navigation"
            description="Renommez les catégories qui organisent les liens de l’administration."
            collapsible
            collapsed
        >
            @php
                $groupLabels = [
                    'dashboards' => 'Tableaux de bord',
                    'withdrawals' => 'Retraits',
                    'sales' => 'Ventes',
                    'catalog' => 'Catalogue',
                    'communication' => 'Communication',
                    'management' => 'Gestion',
                ];
            @endphp

            <div class="flex flex-col gap-4">
                <h3 class="font-medium text-gray-950 dark:text-white">Noms des groupes</h3>
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($data['groups'] as $groupKey => $groupLabel)
                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $groupLabels[$groupKey] }}</span>
                            <input
                                type="text"
                                wire:model="data.groups.{{ $groupKey }}"
                                maxlength="80"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                        </label>
                    @endforeach
                </div>
            </div>
        </x-filament::section>

        <x-filament::section
            heading="Contenu et emplacement des blocs"
            description="Pour chaque tableau de bord, vous pouvez masquer un bloc, changer son texte et régler son ordre d’affichage."
            collapsible
            collapsed
        >
            @php
                $dashboardLabels = [
                    'home' => 'Accueil',
                    'shop' => 'Boutique',
                    'hr' => 'Ressources humaines',
                ];
            @endphp

            <div class="flex flex-col gap-6">
                @foreach ($data['dashboards'] as $dashboardKey => $dashboard)
                    <x-filament::section :heading="$dashboardLabels[$dashboardKey]">
                        <div class="flex flex-col gap-4">
                            @foreach ($dashboard['sections'] as $sectionKey => $section)
                                <div class="flex flex-col gap-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <h3 class="font-medium text-gray-950 dark:text-white">{{ $section['label'] }}</h3>
                                        <label class="flex items-center gap-2">
                                            <input
                                                type="checkbox"
                                                wire:model="data.dashboards.{{ $dashboardKey }}.sections.{{ $sectionKey }}.visible"
                                                class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                                            >
                                            <span class="text-sm text-gray-700 dark:text-gray-300">Afficher ce bloc</span>
                                        </label>
                                    </div>

                                    <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_8rem]">
                                        <label class="flex flex-col gap-2">
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Titre</span>
                                            <input
                                                type="text"
                                                wire:model="data.dashboards.{{ $dashboardKey }}.sections.{{ $sectionKey }}.title"
                                                maxlength="120"
                                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                            >
                                        </label>

                                        <label class="flex flex-col gap-2">
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Ordre</span>
                                            <input
                                                type="number"
                                                min="0"
                                                max="999"
                                                wire:model="data.dashboards.{{ $dashboardKey }}.sections.{{ $sectionKey }}.sort"
                                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                            >
                                        </label>
                                    </div>

                                    <label class="flex flex-col gap-2">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Description</span>
                                        <textarea
                                            wire:model="data.dashboards.{{ $dashboardKey }}.sections.{{ $sectionKey }}.description"
                                            maxlength="255"
                                            rows="2"
                                            class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                        ></textarea>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </x-filament::section>
                @endforeach
            </div>
        </x-filament::section>

        <div class="flex flex-wrap items-center justify-end gap-3">
            <x-filament::button
                type="button"
                color="gray"
                wire:click="resetToDefaults"
                wire:confirm="Restaurer les couleurs, menus et blocs par défaut ?"
            >
                Restaurer les valeurs par défaut
            </x-filament::button>
            <x-filament::button type="submit">
                Enregistrer la personnalisation
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
