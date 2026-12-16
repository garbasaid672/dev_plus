@extends('layouts.app')

@section('title', 'Modifier mon compte')

@section('content')
<div class="py-12">
    <div class="mx-auto max-w-2xl px-5">
        <div class="rounded-2xl bg-white p-8 shadow-lg">
            <p class="text-[11px] font-medium uppercase tracking-[0.24em] text-[#B89362]">Première connexion</p>
            <h2 class="mt-2 font-serif text-3xl text-[#0A0A0A]">Modifier mon compte</h2>
            <p class="mt-3 text-sm leading-relaxed text-[#6E685F]">
                Bienvenue ! Avant d’accéder à l’administration, vérifiez et modifiez les informations de votre compte.
                Les changements sont immédiatement visibles par l’administrateur.
            </p>

            @if (session('success'))
                <p class="mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</p>
            @endif

            <form method="POST" action="{{ route('assistant.profile.update') }}" class="mt-6 flex flex-col gap-5">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-[#0A0A0A]">Nom complet</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border border-[#0A0A0A]/15 px-3.5 py-2.5 text-sm focus:border-[#B89362] focus:outline-none focus:ring-2 focus:ring-[#D4AF7C]/40">
                    @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-[#0A0A0A]">Adresse e-mail</span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border border-[#0A0A0A]/15 px-3.5 py-2.5 text-sm focus:border-[#B89362] focus:outline-none focus:ring-2 focus:ring-[#D4AF7C]/40">
                    @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-[#0A0A0A]">Téléphone</span>
                    <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                        class="w-full rounded-lg border border-[#0A0A0A]/15 px-3.5 py-2.5 text-sm focus:border-[#B89362] focus:outline-none focus:ring-2 focus:ring-[#D4AF7C]/40">
                    @error('phone_number') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-[#0A0A0A]">Nouveau mot de passe <span class="font-normal text-[#6E685F]">(laisser vide pour garder l’actuel)</span></span>
                    <input type="password" name="password" autocomplete="new-password"
                        class="w-full rounded-lg border border-[#0A0A0A]/15 px-3.5 py-2.5 text-sm focus:border-[#B89362] focus:outline-none focus:ring-2 focus:ring-[#D4AF7C]/40">
                    @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-medium text-[#0A0A0A]">Mot de passe actuel <span class="font-normal text-[#6E685F]">(requis si vous changez de mot de passe)</span></span>
                    <input type="password" name="current_password" autocomplete="current-password"
                        class="w-full rounded-lg border border-[#0A0A0A]/15 px-3.5 py-2.5 text-sm focus:border-[#B89362] focus:outline-none focus:ring-2 focus:ring-[#D4AF7C]/40">
                    @error('current_password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </label>

                <button type="submit" class="mt-2 bg-[#0A0A0A] px-6 py-3 text-xs font-medium uppercase tracking-[0.2em] text-[#F8F6F1] transition-colors hover:bg-[#B89362]">
                    Enregistrer et continuer
                </button>
            </form>

            <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="text-sm text-[#6E685F] underline underline-offset-4 hover:text-[#0A0A0A]">
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
