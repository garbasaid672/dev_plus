@props([
    'dark' => false,
    'categories' => collect(),
])

@php
    $whatsappHref = \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, je souhaite être conseillée.');
    $initialHeaderClasses = $dark
        ? 'bg-[#0A0A0A] text-[#F8F6F1] border-white/10'
        : 'bg-[#F8F6F1]/95 text-[#0A0A0A] border-[#0A0A0A]/10 backdrop-blur-md';
@endphp

<header
    x-data="{
        mobileOpen: false,
        searchOpen: false,
        scrolled: false,
        isDark: @js((bool) $dark),
        init() {
            this.scrolled = window.scrollY > 28;
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 28;
            }, { passive: true });
        },
        toggleSearch() {
            this.searchOpen = !this.searchOpen;
            if (this.searchOpen) {
                this.mobileOpen = false;
                this.$nextTick(() => this.$refs.searchInput?.focus());
            }
        }
    }"
    @keydown.escape.window="mobileOpen = false; searchOpen = false"
    class="sticky top-0 z-40 border-b transition-colors duration-300 {{ $initialHeaderClasses }}"
    :class="scrolled
        ? 'bg-[#0A0A0A]/95 text-[#F8F6F1] border-white/10 backdrop-blur-md'
        : (isDark ? 'bg-[#0A0A0A] text-[#F8F6F1] border-white/10' : 'bg-[#F8F6F1]/95 text-[#0A0A0A] border-[#0A0A0A]/10 backdrop-blur-md')"
>
    <div class="editorial-container">
        <div class="relative flex h-16 sm:h-20 items-center justify-between lg:grid lg:grid-cols-3">
            {{-- Left navigation (desktop) / Menu trigger (mobile & tablet) --}}
            <div class="flex items-center gap-6">
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen; searchOpen = false"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    :aria-label="mobileOpen ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation'"
                    class="inline-flex lg:hidden items-center gap-2 py-2 text-[11px] font-medium tracking-[0.2em] uppercase focus-visible:outline-2 focus-visible:outline-[#D4AF7C]"
                >
                    <span class="flex flex-col gap-1.5 w-5" aria-hidden="true">
                        <span class="block h-px w-full bg-current transition-transform duration-300" :class="mobileOpen ? 'translate-y-[3.5px] rotate-45' : ''"></span>
                        <span class="block h-px w-full bg-current transition-transform duration-300" :class="mobileOpen ? '-translate-y-[3.5px] -rotate-45' : ''"></span>
                    </span>
                    <span class="hidden sm:inline" x-text="mobileOpen ? 'Fermer' : 'Menu'">Menu</span>
                </button>

                <nav aria-label="Navigation principale" class="hidden lg:flex items-center gap-7">
                    <a
                        href="{{ route('catalog') }}"
                        class="text-[11px] font-medium tracking-[0.2em] uppercase transition-colors hover:text-[#D4AF7C] {{ request()->routeIs('catalog', 'category.show') ? 'text-[#D4AF7C]' : '' }}"
                    >
                        Catalogue
                    </a>
                    <a
                        href="{{ route('pages.maison') }}"
                        class="text-[11px] font-medium tracking-[0.2em] uppercase transition-colors hover:text-[#D4AF7C] {{ request()->routeIs('pages.maison') ? 'text-[#D4AF7C]' : '' }}"
                    >
                        La Maison
                    </a>
                    <a
                        href="{{ route('pages.atelier') }}"
                        class="text-[11px] font-medium tracking-[0.2em] uppercase transition-colors hover:text-[#D4AF7C] {{ request()->routeIs('pages.atelier') ? 'text-[#D4AF7C]' : '' }}"
                    >
                        Atelier
                    </a>
                </nav>
            </div>

            {{-- Center brand signature --}}
            <div class="absolute left-1/2 -translate-x-1/2 lg:static lg:translate-x-0 flex justify-center">
                <a href="{{ route('home') }}" class="group flex flex-col items-center text-center focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#D4AF7C]">
                    <span class="font-serif text-lg sm:text-2xl tracking-[0.2em] sm:tracking-[0.22em] uppercase font-normal leading-none whitespace-nowrap">
                        Sarahluxury
                    </span>
                    <span class="mt-1 text-[9px] tracking-[0.3em] sm:tracking-[0.34em] uppercase opacity-75 group-hover:text-[#D4AF7C] group-hover:opacity-100 transition-colors whitespace-nowrap">
                        Abaya · Parfumerie
                    </span>
                </a>
            </div>

            {{-- Right utilities --}}
            <div class="flex items-center justify-end gap-4 sm:gap-5 xl:gap-7">
                <button
                    type="button"
                    @click="toggleSearch()"
                    :aria-expanded="searchOpen.toString()"
                    aria-label="Rechercher une pièce"
                    class="inline-flex items-center gap-2 py-2 text-[11px] font-medium tracking-[0.2em] uppercase transition-colors hover:text-[#D4AF7C] focus-visible:outline-2 focus-visible:outline-[#D4AF7C]"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" stroke-linecap="square" />
                    </svg>
                    <span class="hidden xl:inline">Rechercher</span>
                </button>

                <a
                    href="{{ route('pages.conciergerie') }}"
                    class="hidden lg:inline-block text-[11px] font-medium tracking-[0.2em] uppercase transition-colors hover:text-[#D4AF7C] {{ request()->routeIs('pages.conciergerie') ? 'text-[#D4AF7C]' : '' }}"
                >
                    Conciergerie
                </a>

                <a
                    href="{{ $whatsappHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center gap-2 border px-3.5 py-2 text-[10px] font-medium tracking-[0.2em] uppercase transition-colors hover:border-[#D4AF7C] hover:text-[#D4AF7C] {{ $dark ? 'border-white/25' : 'border-[#0A0A0A]/25' }}"
                    :class="(scrolled || isDark) ? 'border-white/25' : 'border-[#0A0A0A]/25'"
                >
                    <span>WhatsApp</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Search slide-down bar --}}
    <div
        x-show="searchOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-white/10 bg-[#0A0A0A] text-[#F8F6F1]"
    >
        <div class="editorial-container py-6">
            <form action="{{ route('catalog') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-4">
                <label for="header-search-input" class="sr-only">Rechercher dans le catalogue</label>
                <input
                    id="header-search-input"
                    x-ref="searchInput"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Rechercher une abaya, une matière, un extrait de parfum…"
                    class="w-full border-b border-white/25 bg-transparent py-2.5 font-serif text-xl sm:text-2xl text-[#F8F6F1] placeholder:text-white/35 focus:border-[#D4AF7C] focus:outline-none"
                >
                <div class="flex items-center justify-end gap-4 shrink-0">
                    <button
                        type="submit"
                        class="border border-[#D4AF7C] px-5 py-2.5 text-[11px] font-medium tracking-[0.2em] uppercase text-[#D4AF7C] transition-colors hover:bg-[#D4AF7C] hover:text-[#0A0A0A]"
                    >
                        Explorer
                    </button>
                    <button
                        type="button"
                        @click="searchOpen = false"
                        class="text-[11px] tracking-[0.2em] uppercase text-white/55 hover:text-white"
                    >
                        Fermer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Mobile & tablet full-screen navigation drawer --}}
    <div
        id="mobile-nav-drawer"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-x-0 top-16 sm:top-20 bottom-0 z-50 overflow-y-auto bg-[#0A0A0A] text-[#F8F6F1] lg:hidden"
    >
        <div class="editorial-container flex min-h-full flex-col justify-between py-10">
            <nav aria-label="Navigation mobile" class="space-y-6">
                <div class="space-y-4 border-b border-white/10 pb-8">
                    <p class="editorial-kicker text-[10px] text-[#D4AF7C]">Découvrir</p>
                    <a href="{{ route('home') }}" @click="mobileOpen = false" class="block font-serif text-3xl text-[#F8F6F1] hover:text-[#D4AF7C]">Accueil</a>
                    <a href="{{ route('catalog') }}" @click="mobileOpen = false" class="block font-serif text-3xl text-[#F8F6F1] hover:text-[#D4AF7C]">Toutes les pièces</a>
                    <a href="{{ route('pages.maison') }}" @click="mobileOpen = false" class="block font-serif text-3xl text-[#F8F6F1] hover:text-[#D4AF7C]">La Maison</a>
                    <a href="{{ route('pages.atelier') }}" @click="mobileOpen = false" class="block font-serif text-3xl text-[#F8F6F1] hover:text-[#D4AF7C]">Atelier &amp; Entretien</a>
                    <a href="{{ route('pages.conciergerie') }}" @click="mobileOpen = false" class="block font-serif text-3xl text-[#F8F6F1] hover:text-[#D4AF7C]">Conciergerie privée</a>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="space-y-3 pt-2">
                        <p class="editorial-kicker text-[10px] text-white/45">Collections</p>
                        <div class="grid grid-cols-1 gap-2.5">
                            @foreach ($categories as $category)
                                <a
                                    href="{{ route('category.show', $category->slug) }}"
                                    @click="mobileOpen = false"
                                    class="flex items-center justify-between py-1.5 text-sm tracking-wide text-white/80 hover:text-[#D4AF7C]"
                                >
                                    <span>{{ $category->name }}</span>
                                    <span class="text-xs text-white/40">→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </nav>

            <div class="mt-10 border-t border-white/10 pt-6">
                <p class="editorial-kicker text-[10px] text-white/45">Service Privé</p>
                <a
                    href="{{ $whatsappHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-3 inline-flex w-full items-center justify-between border border-[#D4AF7C]/60 px-5 py-3.5 text-xs font-medium tracking-[0.2em] uppercase text-[#D4AF7C]"
                >
                    <span>Écrire sur WhatsApp</span>
                    <span>{{ \App\Support\ShopHelper::whatsappDisplay() }}</span>
                </a>
            </div>
        </div>
    </div>
</header>
