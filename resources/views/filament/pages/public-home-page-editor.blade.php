<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                Modifiez la page visible par les visiteurs, puis publiez-la quand elle est prête.
            </p>
            <a
                href="{{ route('home.preview') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
            >
                Prévisualiser le brouillon
            </a>
        </div>

        <form wire:submit="saveDraft" class="flex flex-col gap-6">
            <x-filament::section
                heading="Contenu principal"
                description="Le titre, le texte et le bouton affichés en haut de la page."
            >
                <div class="grid gap-5">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-medium text-gray-950 dark:text-white">Titre principal</span>
                        <input
                            type="text"
                            wire:model="data.title"
                            maxlength="120"
                            required
                            class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                        @error('data.title')
                            <span class="text-sm text-danger-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-medium text-gray-950 dark:text-white">Description</span>
                        <textarea
                            wire:model="data.description"
                            maxlength="1000"
                            rows="3"
                            class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        ></textarea>
                    </label>

                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-950 dark:text-white">Texte du bouton (facultatif)</span>
                            <input
                                type="text"
                                wire:model="data.button_label"
                                maxlength="60"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                        </label>

                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-950 dark:text-white">Lien du bouton</span>
                            <input
                                type="text"
                                wire:model="data.button_url"
                                maxlength="2048"
                                placeholder="/boutique ou https://exemple.com"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                            @error('data.button_url')
                                <span class="text-sm text-danger-600">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section
                heading="Couleurs de la page"
                description="Choisissez les couleurs du fond, du texte et des éléments importants."
            >
                <div class="grid gap-5 sm:grid-cols-3">
                    @foreach ([
                        'background_color' => 'Fond',
                        'text_color' => 'Texte',
                        'accent_color' => 'Accent et boutons',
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
                heading="En-tête et pied de page"
                description="L’en-tête reste en haut et le pied de page en bas. Ajoutez vos liens puis choisissez leur emplacement."
            >
                <div class="flex flex-col gap-4">
                    @forelse ($data['menu_links'] as $index => $menuLink)
                        <div
                            wire:key="public-home-menu-link-{{ $menuLink['id'] }}"
                            class="grid gap-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700 md:grid-cols-[1fr_1fr_12rem_auto]"
                        >
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Nom du lien</span>
                                <input
                                    type="text"
                                    wire:model="data.menu_links.{{ $index }}.label"
                                    maxlength="60"
                                    required
                                    class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                >
                                @error("data.menu_links.{$index}.label")
                                    <span class="text-sm text-danger-600">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Adresse du lien</span>
                                <input
                                    type="text"
                                    wire:model="data.menu_links.{{ $index }}.url"
                                    maxlength="2048"
                                    required
                                    placeholder="/contact ou https://exemple.com"
                                    class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                >
                                @error("data.menu_links.{$index}.url")
                                    <span class="text-sm text-danger-600">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Emplacement</span>
                                <select
                                    wire:model="data.menu_links.{{ $index }}.location"
                                    class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                >
                                    <option value="header">En-tête</option>
                                    <option value="footer">Pied de page</option>
                                </select>
                            </label>

                            <div class="flex items-end">
                                <x-filament::button
                                    type="button"
                                    color="danger"
                                    size="sm"
                                    wire:click="removeMenuLink({{ $index }})"
                                    wire:confirm="Supprimer ce lien de menu ?"
                                >
                                    Supprimer
                                </x-filament::button>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            Aucun lien de menu. Ajoutez-en un pour l’en-tête ou le pied de page.
                        </p>
                    @endforelse

                    @error('data.menu_links')
                        <span class="text-sm text-danger-600">{{ $message }}</span>
                    @enderror

                    <div>
                        <x-filament::button
                            type="button"
                            color="gray"
                            wire:click="addMenuLink"
                            :disabled="count($data['menu_links']) >= 20"
                        >
                            Ajouter un lien de menu
                        </x-filament::button>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section
                heading="Blocs de contenu"
                description="Ajoutez des sections sous le contenu principal, puis placez chacune en haut ou en bas de cette liste."
            >
                <div class="flex flex-col gap-4">
                    @foreach ($data['blocks'] as $index => $block)
                        <div
                            wire:key="public-home-block-{{ $block['id'] }}"
                            class="flex flex-col gap-4 rounded-xl border border-gray-200 p-4 dark:border-gray-700"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h3 class="font-medium text-gray-950 dark:text-white">
                                    {{ match ($block['type']) {
                                        'text' => 'Bloc de texte',
                                        'image' => 'Bloc image',
                                        'video' => 'Bloc vidéo',
                                        'button' => 'Bloc bouton / lien',
                                        default => 'Bloc de contenu',
                                    } }}
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <x-filament::button
                                        type="button"
                                        color="gray"
                                        size="sm"
                                        wire:click="moveBlockToTop({{ $index }})"
                                        :disabled="$index === 0"
                                        aria-label="Placer la section en haut"
                                    >
                                        En haut
                                    </x-filament::button>
                                    <x-filament::button
                                        type="button"
                                        color="gray"
                                        size="sm"
                                        wire:click="moveBlockToBottom({{ $index }})"
                                        :disabled="$index === count($data['blocks']) - 1"
                                        aria-label="Placer la section en bas"
                                    >
                                        En bas
                                    </x-filament::button>
                                    <x-filament::button
                                        type="button"
                                        color="danger"
                                        size="sm"
                                        wire:click="removeBlock({{ $index }})"
                                        wire:confirm="Supprimer ce bloc ?"
                                    >
                                        Supprimer
                                    </x-filament::button>
                                </div>
                            </div>

                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Titre du bloc (facultatif)</span>
                                <input
                                    type="text"
                                    wire:model="data.blocks.{{ $index }}.title"
                                    maxlength="120"
                                    class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                >
                                @error("data.blocks.{$index}.title")
                                    <span class="text-sm text-danger-600">{{ $message }}</span>
                                @enderror
                            </label>

                            @if ($block['type'] === 'text')
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Texte</span>
                                    <textarea
                                        wire:model="data.blocks.{{ $index }}.text"
                                        maxlength="2000"
                                        rows="5"
                                        class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    ></textarea>
                                    @error("data.blocks.{$index}.text")
                                        <span class="text-sm text-danger-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            @elseif ($block['type'] === 'button')
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Lien du bouton</span>
                                    <input
                                        type="text"
                                        wire:model="data.blocks.{{ $index }}.button_url"
                                        maxlength="2048"
                                        required
                                        placeholder="/boutique ou https://exemple.com"
                                        class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                    >
                                    @error("data.blocks.{$index}.button_url")
                                        <span class="text-sm text-danger-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            @elseif ($block['type'] === 'image')
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Image (JPG, PNG ou WebP, 5 Mo maximum)</span>
                                    <input
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        wire:model="data.blocks.{{ $index }}.image_upload"
                                        class="text-sm text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 dark:text-gray-300 dark:file:bg-gray-800"
                                    >
                                    @if (filled($block['media_path'] ?? null))
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Une image est enregistrée. Choisissez un fichier pour la remplacer.</span>
                                    @endif
                                    @error("data.blocks.{$index}.image_upload")
                                        <span class="text-sm text-danger-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            @elseif ($block['type'] === 'video')
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Vidéo MP4 ou WebM (10 Mo maximum)</span>
                                    <input
                                        type="file"
                                        accept="video/mp4,video/webm"
                                        wire:model="data.blocks.{{ $index }}.video_upload"
                                        class="text-sm text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-2 dark:text-gray-300 dark:file:bg-gray-800"
                                    >
                                    @if (filled($block['media_path'] ?? null))
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Une vidéo est enregistrée. Choisissez un fichier pour la remplacer.</span>
                                    @endif
                                    @error("data.blocks.{$index}.video_upload")
                                        <span class="text-sm text-danger-600">{{ $message }}</span>
                                    @enderror
                                </label>
                            @endif
                        </div>
                    @endforeach

                    @error('data.blocks')
                        <span class="text-sm text-danger-600">{{ $message }}</span>
                    @enderror

                    <div class="flex flex-wrap items-end gap-3">
                        <label class="flex flex-col gap-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Type de section</span>
                            <select
                                wire:model="newBlockType"
                                class="rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            >
                                <option value="text">Texte</option>
                                <option value="image">Image</option>
                                <option value="video">Vidéo</option>
                                <option value="button">Bouton / lien</option>
                            </select>
                        </label>
                        <x-filament::button
                            type="button"
                            wire:click="addSelectedBlock"
                            :disabled="count($data['blocks']) >= 12"
                        >
                            Ajouter une section
                        </x-filament::button>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Maximum : 12 blocs. Les téléversements vidéo sont limités à 10 Mo par fichier.</p>
                </div>
            </x-filament::section>

            <div class="flex flex-wrap items-center justify-end gap-3">
                <x-filament::button type="submit" color="gray">
                    Enregistrer le brouillon
                </x-filament::button>
                <x-filament::button
                    type="button"
                    wire:click="publish"
                    wire:confirm="Publier cette version et la rendre visible à tous les visiteurs ?"
                >
                    Publier la page
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
