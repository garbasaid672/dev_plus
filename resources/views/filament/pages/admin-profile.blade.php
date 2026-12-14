<x-filament-panels::page>
    <x-filament::section heading="Modifier mon profil">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-lg mx-auto animate-in fade-in-up">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 tracking-wide">Modifier mon profil</h2>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')
<br>
                <!-- Nom -->
                <div class="opacity-0 animate-in fade-in-down" style="transition-delay: 0ms;">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input
                        type="text"
                        name="nom"
                        value="{{ old('nom', auth()->user()->nom ?? '') }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors shadow-sm hover:border-primary-500"
                        placeholder="Votre nom"
                    >
                    @error('nom')
                        <p class="mt-2 text-sm text-red-600">Erreur : {{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="opacity-0 animate-in fade-in-down" style="transition-delay: 0ms;">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        required
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors shadow-sm hover:border-primary-500"
                        placeholder="votre@email.com"
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">Erreur : {{ $message }}</p>
                    @enderror
                </div>

                <!-- Old Password -->
                <div class="opacity-0 animate-in fade-in-down" style="transition-delay: 100ms;">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Ancien mot de passe
                        <span class="text-xs text-gray-500">Requis pour changer le mot de passe</span>
                    </label>
                    <input
                        type="password"
                        name="old_password"
                        required
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors shadow-sm hover:border-primary-500"
                        placeholder="Votre mot de passe actuel"
                    >
                    @error('old_password')
                        <p class="mt-2 text-sm text-red-600">Erreur : {{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="opacity-0 animate-in fade-in-down" style="transition-delay: 200ms;">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nouveau mot de passe
                        <span class="text-xs text-gray-500">Laissez vide pour garder le mot de passe actuel</span>
                    </label>
                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors shadow-sm hover:border-primary-500"
                        placeholder="Nouveau mot de passe (optionnel)"
                    >
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">Erreur : {{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div>
                    <x-filament::button type="submit"
                        class="w-full bg-primary-600 text-white font-medium py-3 px-4 rounded-lg hover:bg-primary-700 hover:text-gray-900 transition-colors duration-300 shadow-lg transform hover:scale-105">
                        Enregistrer les modifications
                    </x-filament::button>
                </div>
            </form>
        </div>
    </x-filament::section>
</x-filament-panels::page>
