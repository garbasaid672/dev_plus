<div class="flex justify-end px-3 sm:px-4">
    <form method="POST" action="{{ filament()->getLogoutUrl() }}">
        @csrf
        <x-filament::button type="submit" color="gray" size="sm">
            Déconnexion
        </x-filament::button>
    </form>
</div>
