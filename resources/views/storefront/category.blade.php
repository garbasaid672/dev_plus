<x-storefront.layout
    :title="$category->name"
    :description="$category->description ?: 'Collection '.$category->name.' — Sarahluxury ABAYA.'"
    :dark-header="true"
    :categories="$categories"
>
    {{-- En-tête immersif de catégorie --}}
    <section class="bg-[#0A0A0A] text-[#F8F6F1] py-16 sm:py-20 lg:py-24">
        <div class="editorial-container">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <nav aria-label="Fil d'Ariane" class="flex items-center gap-3 text-[11px] tracking-[0.2em] uppercase text-white/50">
                        <a href="{{ route('home') }}" class="hover:text-[#D4AF7C]">Accueil</a>
                        <span>/</span>
                        <a href="{{ route('catalog') }}" class="hover:text-[#D4AF7C]">Catalogue</a>
                        <span>/</span>
                        <span class="text-[#D4AF7C]">{{ $category->name }}</span>
                    </nav>

                    <h1 class="mt-6 editorial-display text-4xl sm:text-6xl lg:text-7xl text-[#F8F6F1]">
                        {{ $category->name }}
                    </h1>

                    @if ($category->description)
                        <p class="mt-6 max-w-xl text-sm sm:text-base leading-relaxed text-white/70">
                            {{ $category->description }}
                        </p>
                    @endif

                    <div class="mt-10 flex flex-wrap items-center gap-6 border-t border-white/12 pt-6">
                        <span class="editorial-kicker text-[10px] text-white/50">
                            {{ $articles->total() }} {{ $articles->total() > 1 ? 'pièces' : 'pièce' }}
                        </span>

                        <form method="GET" action="{{ route('category.show', $category->slug) }}" class="ml-auto">
                            <label for="category-sort" class="sr-only">Trier par</label>
                            <select
                                id="category-sort"
                                name="sort"
                                onchange="this.form.submit()"
                                class="border-b border-white/25 bg-[#0A0A0A] py-1.5 pr-4 text-xs text-[#F8F6F1] focus:border-[#D4AF7C] focus:outline-none"
                            >
                                <option value="recent" @selected($sort === 'recent')>Sélection éditoriale</option>
                                <option value="price_asc" @selected($sort === 'price_asc')>Tarif croissant</option>
                                <option value="price_desc" @selected($sort === 'price_desc')>Tarif décroissant</option>
                            </select>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-4 lg:col-start-9">
                    <x-storefront.photo-slot
                        :src="$category->coverUrl()"
                        :alt="$category->name"
                        ratio="aspect-[4/5]"
                        :slot-code="'COLLECTION · '.$category->name"
                        :caption="$category->description ?: 'Visuel d’ouverture de la collection '.$category->name"
                        theme="dark"
                        :eager="true"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- Navigation transversale entre collections --}}
    @if ($categories->count() > 1)
        <div class="border-b border-[#0A0A0A]/10 bg-[#ECE7DD]/45">
            <div class="editorial-container py-4">
                <nav aria-label="Autres collections" class="flex items-center gap-6 overflow-x-auto whitespace-nowrap">
                    <span class="editorial-kicker text-[10px] text-[#6E685F] shrink-0">Collections :</span>
                    @foreach ($categories as $item)
                        <a
                            href="{{ route('category.show', $item->slug) }}"
                            class="text-xs tracking-[0.16em] uppercase transition-colors {{ $item->is($category) ? 'text-[#0A0A0A] font-medium underline underline-offset-4' : 'text-[#6E685F] hover:text-[#0A0A0A]' }}"
                        >
                            {{ $item->name }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    @endif

    {{-- Liste des pièces de la catégorie --}}
    <section class="bg-[#F8F6F1] py-16 sm:py-20 lg:py-24">
        <div class="editorial-container">
            @if ($articles->isNotEmpty())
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
                <div class="border border-[#0A0A0A]/10 bg-[#ECE7DD]/45 p-10 sm:p-16 text-center">
                    <p class="editorial-kicker text-[#6E685F]">{{ $category->name }}</p>
                    <h2 class="mt-3 font-serif text-3xl text-[#0A0A0A]">
                        Les pièces de cette collection seront dévoilées prochainement.
                    </h2>
                    <div class="mt-8 flex justify-center gap-8">
                        <a href="{{ route('catalog') }}" class="editorial-link text-[#0A0A0A]">
                            <span>Explorer le catalogue</span>
                        </a>
                        <a
                            href="{{ \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, je m’intéresse à la collection '.$category->name.'.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="editorial-link text-[#B89362]"
                        >
                            <span>Demander sur WhatsApp ↗</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-storefront.layout>
