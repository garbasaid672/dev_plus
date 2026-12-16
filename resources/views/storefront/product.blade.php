@php
    $initialVariantIndex = 0;
    foreach ($variants as $idx => $variant) {
        if ($variant['in_stock']) {
            $initialVariantIndex = $idx;
            break;
        }
    }

    $productConfig = [
        'images' => $galleryUrls,
        'variants' => $variants,
        'initialVariantIndex' => $initialVariantIndex,
        'basePrice' => $article->price !== null ? (float) $article->price : null,
        'currency' => config('shop.currency', 'FCFA'),
        'title' => $article->title,
        'whatsappBase' => \App\Support\ShopHelper::whatsappUrl(),
    ];
@endphp

<x-storefront.layout
    :title="$article->title"
    :description="$article->excerpt ?: $article->title.' — '.config('shop.brand_name')"
    :categories="$categories ?? collect()"
>
    <section
        x-data="productDetail(@js($productConfig))"
        @keydown.escape.window="zoomOpen = false"
        class="bg-[#F8F6F1] text-[#0A0A0A] pt-8 pb-28 sm:pt-12 lg:pb-24"
    >
        <div class="editorial-container">
            {{-- Fil d'Ariane --}}
            <nav aria-label="Fil d'Ariane" class="mb-8 flex flex-wrap items-center gap-2.5 text-[11px] tracking-[0.18em] uppercase text-[#6E685F]">
                <a href="{{ route('home') }}" class="hover:text-[#0A0A0A] transition-colors">Accueil</a>
                <span>/</span>
                <a href="{{ route('catalog') }}" class="hover:text-[#0A0A0A] transition-colors">Catalogue</a>
                @if ($article->category)
                    <span>/</span>
                    <a href="{{ route('category.show', $article->category->slug) }}" class="hover:text-[#0A0A0A] transition-colors">
                        {{ $article->category->name }}
                    </a>
                @endif
                <span>/</span>
                <span class="text-[#0A0A0A]">{{ $article->title }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-14">
                {{-- Colonne Gauche : Galerie Photographique --}}
                <div class="lg:col-span-7">
                    @if (count($galleryUrls) > 0)
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                            @if (count($galleryUrls) > 1)
                                <div class="order-2 flex gap-3 overflow-x-auto sm:order-1 sm:col-span-2 sm:flex-col">
                                    @foreach ($galleryUrls as $index => $url)
                                        <button
                                            type="button"
                                            @click="selectImage({{ $index }})"
                                            :aria-label="'Afficher la vue ' + ({{ $index }} + 1)"
                                            class="relative shrink-0 w-20 sm:w-full aspect-[3/4] overflow-hidden border transition-all focus-visible:outline-2 focus-visible:outline-[#D4AF7C]"
                                            :class="activeImageIndex === {{ $index }} ? 'border-[#0A0A0A] opacity-100' : 'border-transparent opacity-55 hover:opacity-90'"
                                        >
                                            <img
                                                src="{{ $url }}"
                                                alt="{{ $article->title }} — vue {{ $index + 1 }}"
                                                class="h-full w-full object-cover"
                                                loading="lazy"
                                                width="240"
                                                height="320"
                                            >
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <div class="{{ count($galleryUrls) > 1 ? 'order-1 sm:order-2 sm:col-span-10' : 'sm:col-span-12' }}">
                                <div class="relative aspect-[3/4] w-full overflow-hidden bg-[#ECE7DD]">
                                    <template x-if="activeImage">
                                        <img
                                            :src="activeImage"
                                            alt="{{ $article->title }}"
                                            class="h-full w-full object-cover cursor-zoom-in"
                                            width="1200"
                                            height="1600"
                                            @click="zoomOpen = true"
                                        >
                                    </template>

                                    @if (count($galleryUrls) > 1)
                                        <div class="absolute inset-x-4 bottom-4 flex items-center justify-between pointer-events-none">
                                            <button
                                                type="button"
                                                @click="prevImage()"
                                                aria-label="Image précédente"
                                                class="pointer-events-auto flex h-10 w-10 items-center justify-center bg-[#0A0A0A]/75 text-[#F8F6F1] backdrop-blur-sm transition-colors hover:bg-[#0A0A0A]"
                                            >
                                                ←
                                            </button>
                                            <span class="pointer-events-auto bg-[#0A0A0A]/75 px-3 py-1 text-[10px] tracking-[0.2em] uppercase text-[#F8F6F1] backdrop-blur-sm">
                                                <span x-text="activeImageIndex + 1">1</span> / {{ count($galleryUrls) }}
                                            </span>
                                            <button
                                                type="button"
                                                @click="nextImage()"
                                                aria-label="Image suivante"
                                                class="pointer-events-auto flex h-10 w-10 items-center justify-center bg-[#0A0A0A]/75 text-[#F8F6F1] backdrop-blur-sm transition-colors hover:bg-[#0A0A0A]"
                                            >
                                                →
                                            </button>
                                        </div>
                                    @endif

                                    <button
                                        type="button"
                                        @click="zoomOpen = true"
                                        class="absolute top-4 right-4 bg-[#F8F6F1]/90 px-3 py-1.5 text-[10px] font-medium tracking-[0.18em] uppercase text-[#0A0A0A] backdrop-blur-sm transition-colors hover:bg-[#0A0A0A] hover:text-[#F8F6F1]"
                                    >
                                        Agrandir
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <x-storefront.photo-slot
                            :src="null"
                            :alt="$article->title"
                            ratio="aspect-[3/4]"
                            slot-code="FICHE PIÈCE · GALERIE"
                            :caption="$article->title.' — Photographie principale en attente d’import dans Filament.'"
                            theme="light"
                            :eager="true"
                        />
                    @endif
                </div>

                {{-- Colonne Droite : Détails, Variantes & Conciergerie --}}
                <div class="lg:col-span-5">
                    <div class="lg:sticky lg:top-28">
                        @if ($article->category)
                            <a href="{{ route('category.show', $article->category->slug) }}" class="editorial-kicker text-[#6E685F] hover:text-[#0A0A0A]">
                                {{ $article->category->name }}
                            </a>
                        @endif

                        <h1 class="mt-3 editorial-title text-4xl sm:text-5xl text-[#0A0A0A]">
                            {{ $article->title }}
                        </h1>

                        <p class="mt-5 text-xl sm:text-2xl font-medium tracking-wide text-[#0A0A0A]" x-text="formattedPrice">
                            {{ \App\Models\Article::formatAmount($article->startingPrice()) ?? 'Sur demande' }}
                        </p>

                        @if ($article->excerpt)
                            <p class="mt-5 text-sm sm:text-base leading-relaxed text-[#6E685F]">
                                {{ $article->excerpt }}
                            </p>
                        @endif

                        {{-- Sélecteur de variantes --}}
                        @if (count($variants) > 0)
                            <div class="mt-8 border-t border-[#0A0A0A]/12 pt-6">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="editorial-kicker text-[10px] text-[#0A0A0A]">
                                        <span x-text="selectedVariant?.group ? selectedVariant.group : 'Option'">Option</span>
                                    </span>
                                    <a href="{{ route('pages.atelier') }}" class="text-[11px] underline underline-offset-4 text-[#6E685F] hover:text-[#0A0A0A]">
                                        Guide des coupes &amp; longueurs
                                    </a>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2.5" role="radiogroup" aria-label="Choisir une option">
                                    @foreach ($variants as $index => $variant)
                                        <button
                                            type="button"
                                            @click="selectedIndex = {{ $index }}"
                                            @if (! $variant['in_stock']) disabled @endif
                                            :aria-checked="(selectedIndex === {{ $index }}).toString()"
                                            role="radio"
                                            class="min-w-[4.25rem] border px-4 py-2.5 text-xs tracking-wider transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D4AF7C] {{ $variant['in_stock'] ? '' : 'opacity-40 line-through cursor-not-allowed' }}"
                                            :class="selectedIndex === {{ $index }}
                                                ? 'border-[#0A0A0A] bg-[#0A0A0A] text-[#F8F6F1]'
                                                : 'border-[#0A0A0A]/20 bg-transparent text-[#0A0A0A] hover:border-[#0A0A0A]'"
                                        >
                                            <span>{{ $variant['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <template x-if="selectedVariant && selectedVariant.sku">
                                    <p class="mt-3 text-[11px] tracking-wider uppercase text-[#6E685F]">
                                        Réf. <span x-text="selectedVariant.sku"></span>
                                    </p>
                                </template>
                            </div>
                        @endif
                          <form method="GET" action="{{ route('checkout.create') }}" class="space-y-3">
    <input type="hidden" name="article_id" value="{{ $article->id }}">
    <input type="hidden" name="variant_label" x-bind:value="selectedVariant?.label ?? ''">

    <label class="flex items-center justify-between gap-4 text-sm">
        <span>Quantité</span>
        <input type="number" name="quantity" value="1" min="1" max="20" required
               class="w-24 border border-black/20 px-3 py-2 text-center">
    </label>

    <button type="submit"
            class="flex w-full items-center justify-between bg-[#B89362] px-6 py-4 text-xs font-medium tracking-[0.2em] uppercase text-black transition-colors hover:bg-[#a8845a]">
        <span>Payer maintenant</span>
        <span aria-hidden="true">→</span>
    </button>
</form>
                        {{-- Actions principales --}}
                        <div class="mt-8 space-y-3 border-t border-[#0A0A0A]/12 pt-6">
                            <a
                                :href="whatsappHref"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex w-full items-center justify-between bg-[#0A0A0A] px-6 py-4 text-xs font-medium tracking-[0.2em] uppercase text-[#F8F6F1] transition-colors hover:bg-[#141311] hover:text-[#D4AF7C]"
                            >
                                <span>Commander / Réserver sur WhatsApp</span>
                                <span aria-hidden="true">↗</span>
                            </a>

                            <p class="text-xs leading-relaxed text-[#6E685F]">
                                Confirmation immédiate avec notre conciergerie ({{ \App\Support\ShopHelper::whatsappDisplay() }}) : vérification de disponibilité, ajustement éventuel de longueur et modalités de livraison. Le paiement en ligne intégré sera activé dans la prochaine étape.
                            </p>
                        </div>

                        {{-- Accordéons éditoriaux --}}
                        <div x-data="{ openTab: 'details' }" class="mt-10 divide-y divide-[#0A0A0A]/12 border-y border-[#0A0A0A]/12">
                            <div>
                                <button
                                    type="button"
                                    @click="openTab = openTab === 'details' ? null : 'details'"
                                    :aria-expanded="(openTab === 'details').toString()"
                                    class="flex w-full items-center justify-between py-4 text-left text-xs font-medium tracking-[0.18em] uppercase text-[#0A0A0A]"
                                >
                                    <span>Description &amp; Matières</span>
                                    <span x-text="openTab === 'details' ? '−' : '+'" class="text-base font-normal">−</span>
                                </button>
                                <div x-show="openTab === 'details'" x-cloak class="pb-5 text-sm leading-relaxed text-[#6E685F] whitespace-pre-line">
                                    {{ $article->content }}
                                </div>
                            </div>

                            <div>
                                <button
                                    type="button"
                                    @click="openTab = openTab === 'care' ? null : 'care'"
                                    :aria-expanded="(openTab === 'care').toString()"
                                    class="flex w-full items-center justify-between py-4 text-left text-xs font-medium tracking-[0.18em] uppercase text-[#0A0A0A]"
                                >
                                    <span>Livraison &amp; Retouches Atelier</span>
                                    <span x-text="openTab === 'care' ? '−' : '+'" class="text-base font-normal">+</span>
                                </button>
                                <div x-show="openTab === 'care'" x-cloak class="pb-5 text-sm leading-relaxed text-[#6E685F] space-y-2">
                                    <p>Remise en coffret maison à Cotonou sous 24 à 48h, ou expédition internationale suivie.</p>
                                    <p>Ajustement d’ourlet ou conseil sur la hauteur offert avant l’envoi via WhatsApp.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modale Zoom Galerie --}}
        <div
            x-show="zoomOpen"
            x-cloak
            x-transition.opacity
            @click.self="zoomOpen = false"
            role="dialog"
            aria-modal="true"
            aria-label="Aperçu agrandi de la pièce"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#0A0A0A]/95 p-4 sm:p-10"
        >
            <button
                type="button"
                @click="zoomOpen = false"
                class="fixed top-5 right-5 border border-white/25 px-4 py-2 text-[11px] tracking-[0.2em] uppercase text-[#F8F6F1] hover:border-[#D4AF7C] hover:text-[#D4AF7C]"
            >
                Fermer ✕
            </button>

            <template x-if="activeImage">
                <img
                    :src="activeImage"
                    alt="{{ $article->title }}"
                    class="max-h-[88vh] max-w-full object-contain"
                >
            </template>
        </div>

        {{-- Barre mobile sticky d'accès rapide --}}
        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-[#0A0A0A]/15 bg-[#F8F6F1]/95 px-4 py-3 backdrop-blur-md lg:hidden">
            <div class="flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="truncate font-serif text-base text-[#0A0A0A]">{{ $article->title }}</p>
                    <p class="text-xs font-medium text-[#6E685F]" x-text="formattedPrice"></p>
                </div>
                <a
                    :href="whatsappHref"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="shrink-0 bg-[#0A0A0A] px-5 py-3 text-[10px] font-medium tracking-[0.2em] uppercase text-[#F8F6F1]"
                >
                    WhatsApp ↗
                </a>
            </div>
        </div>
    </section>

    {{-- Pièces associées --}}
    @if ($relatedPieces->isNotEmpty())
        <section class="border-t border-[#0A0A0A]/10 bg-[#ECE7DD]/45 py-20 lg:py-28">
            <div class="editorial-container">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="editorial-kicker text-[#6E685F]">Poursuivre la sélection</p>
                        <h2 class="mt-2 editorial-title text-3xl sm:text-4xl text-[#0A0A0A]">
                            Dans le même esprit
                        </h2>
                    </div>
                    <a href="{{ route('catalog') }}" class="editorial-link text-[#0A0A0A]">
                        <span>Tout voir</span>
                    </a>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPieces as $related)
                        <x-storefront.piece-card :article="$related" ratio="aspect-[3/4]" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-storefront.layout>
