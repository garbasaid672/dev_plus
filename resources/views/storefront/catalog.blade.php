<x-storefront.layout
    title="Catalogue"
    description="Explorez l'ensemble des abayas couture et créations de haute parfumerie Sarahluxury ABAYA."
    :categories="$categories"
>
    {{-- En-tête éditorial du catalogue --}}
    <section class="border-b border-[#0A0A0A]/10 bg-[#F8F6F1] pt-14 pb-12 sm:pt-20 sm:pb-16">
        <div class="editorial-container">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="editorial-kicker text-[#6E685F]">Catalogue</p>
                    <h1 class="mt-3 editorial-display text-4xl sm:text-6xl text-[#0A0A0A]">
                        {{ $activeCategory ? $activeCategory->name : 'Toutes les pièces' }}
                    </h1>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base leading-relaxed text-[#6E685F]">
                        {{ $activeCategory?->description ?: 'Abayas aux lignes architecturales et extraits de parfum façonnés pour une allure intemporelle.' }}
                    </p>
                </div>
            </div>

            {{-- Barre de filtres et recherche --}}
            <div class="mt-12 flex flex-col gap-6 border-t border-[#0A0A0A]/12 pt-8 lg:flex-row lg:items-center lg:justify-between">
                {{-- Navigation catégories --}}
                <nav aria-label="Filtrer par catégorie" class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a
                        href="{{ route('catalog', array_filter(['q' => $search ?: null, 'sort' => $sort !== 'recent' ? $sort : null])) }}"
                        class="text-xs font-medium tracking-[0.18em] uppercase pb-1 border-b transition-colors {{ $activeCategory === null ? 'border-[#0A0A0A] text-[#0A0A0A]' : 'border-transparent text-[#6E685F] hover:text-[#0A0A0A]' }}"
                    >
                        Tout voir
                    </a>

                    @foreach ($categories as $categoryItem)
                        <a
                            href="{{ route('catalog', array_filter(['categorie' => $categoryItem->slug, 'q' => $search ?: null, 'sort' => $sort !== 'recent' ? $sort : null])) }}"
                            class="text-xs font-medium tracking-[0.18em] uppercase pb-1 border-b transition-colors {{ $activeCategory?->is($categoryItem) ? 'border-[#0A0A0A] text-[#0A0A0A]' : 'border-transparent text-[#6E685F] hover:text-[#0A0A0A]' }}"
                        >
                            {{ $categoryItem->name }}
                            <span class="ml-1 text-[10px] opacity-55">({{ $categoryItem->articles_count }})</span>
                        </a>
                    @endforeach
                </nav>

                {{-- Recherche + Tri --}}
                <form method="GET" action="{{ route('catalog') }}" class="flex flex-wrap items-center gap-4">
                    @if ($activeCategory)
                        <input type="hidden" name="categorie" value="{{ $activeCategory->slug }}">
                    @endif

                    <div class="relative flex-1 sm:w-56 sm:flex-none">
                        <label for="catalog-search" class="sr-only">Rechercher</label>
                        <input
                            id="catalog-search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Mot-clé…"
                            class="w-full border-b border-[#0A0A0A]/25 bg-transparent py-2 pr-6 text-xs text-[#0A0A0A] placeholder:text-[#6E685F]/70 focus:border-[#0A0A0A] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="catalog-sort" class="sr-only">Trier par</label>
                        <select
                            id="catalog-sort"
                            name="sort"
                            onchange="this.form.submit()"
                            class="border-b border-[#0A0A0A]/25 bg-transparent py-2 pr-4 text-xs tracking-wide text-[#0A0A0A] focus:border-[#0A0A0A] focus:outline-none"
                        >
                            <option value="recent" @selected($sort === 'recent')>Sélection éditoriale</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Tarif croissant</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Tarif décroissant</option>
                        </select>
                    </div>

                    <button
                        type="submit"
                        class="border border-[#0A0A0A]/25 px-4 py-2 text-[10px] font-medium tracking-[0.2em] uppercase text-[#0A0A0A] transition-colors hover:border-[#0A0A0A] hover:bg-[#0A0A0A] hover:text-[#F8F6F1]"
                    >
                        Filtrer
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Grille éditoriale des pièces --}}
    <section class="bg-[#F8F6F1] py-16 sm:py-20 lg:py-24">
        <div class="editorial-container">
            @if ($articles->isNotEmpty())
                <div class="mb-10 flex items-center justify-between text-xs text-[#6E685F]">
                    <span>{{ $articles->total() }} {{ $articles->total() > 1 ? 'pièces disponibles' : 'pièce disponible' }}</span>
                    @if ($search !== '')
                        <a href="{{ route('catalog', array_filter(['categorie' => $activeCategory?->slug])) }}" class="underline underline-offset-4 hover:text-[#0A0A0A]">
                            Réinitialiser la recherche « {{ $search }} »
                        </a>
                    @endif
                </div>

                <div data-gsap-stagger-group class="grid grid-cols-1 gap-x-8 gap-y-16 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <div data-gsap-stagger-item>
                            <x-storefront.piece-card :article="$article" ratio="aspect-[3/4]" />
                        </div>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="mt-16 border-t border-[#0A0A0A]/12 pt-10">
                        {{ $articles->links() }}
                    </div>
                @endif
            @else
                <div class="grid grid-cols-1 gap-10 border border-[#0A0A0A]/10 bg-[#ECE7DD]/45 p-8 sm:p-14 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <p class="editorial-kicker text-[#6E685F]">Collection en préparation</p>
                        <h2 class="mt-3 font-serif text-3xl sm:text-4xl text-[#0A0A0A]">
                            Aucune pièce publiée ne correspond à cette sélection pour le moment.
                        </h2>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#6E685F]">
                            Dès qu’un article est publié depuis l’administration, il apparaît automatiquement ici avec sa galerie et ses variantes. En attendant, notre conciergerie peut vous présenter les pièces disponibles en atelier.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-6">
                            @if ($search !== '' || $activeCategory !== null)
                                <a href="{{ route('catalog') }}" class="editorial-link text-[#0A0A0A]">
                                    <span>Voir tout le catalogue</span>
                                </a>
                            @endif
                            <a
                                href="{{ \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, quelles pièces sont actuellement disponibles en atelier ?') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="editorial-link text-[#B89362] hover:text-[#0A0A0A]"
                            >
                                <span>Demander sur WhatsApp ↗</span>
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <x-storefront.photo-slot
                            :src="null"
                            alt="Aperçu catalogue Sarahluxury"
                            ratio="aspect-[4/5]"
                            slot-code="ARCHIVE · ATELIER"
                            caption="Visuel de présentation en attente de publication catalogue."
                            theme="light"
                        />
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-storefront.layout>
