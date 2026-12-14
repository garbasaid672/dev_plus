<x-filament-panels::page>
    <x-filament::section
        heading="Gérer l'accès de l'assistant"
        description="Sélectionnez les menus auxquels l'administrateur peut donner accès."
    >
        <form method="POST" action="{{ route('admin.assistant.access.update') }}" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4 animate-in fade-in-up">
                @forelse ($menus as $menu)
                    <label class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300">
                        <input
                            type="checkbox"
                            name="menu_ids[]"
                            value="{{ $menu->id }}"
                            @checked(in_array($menu->id, $adminMenus))
                            class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 hover:scale-110 transition-transform duration-150"
                        >
                        <span class="transition-colors hover:text-primary-600">{{ $menu->name }}</span>
                    </label>
                @empty
                    <p class="col-span-2 text-sm text-gray-500 dark:text-gray-400">Aucun menu disponible.</p>
                @endforelse
            </div>

            @error('menu_ids')
                <span class="text-sm text-danger-600">{{ $message }}</span>
            @enderror
            @error('menu_ids.*')
                <span class="text-sm text-danger-600">{{ $message }}</span>
            @enderror

            <div>
                <x-filament::button type="submit">
                    Enregistrer les accès
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>
</x-filament-panels::page>
