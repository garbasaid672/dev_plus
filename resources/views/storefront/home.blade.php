@php
    $heroPiece = $featuredPieces->first();
    $secondaryPieces = $featuredPieces->slice(1)->values();
    $abayaHref = $abayaCategory ? route('category.show', $abayaCategory->slug) : route('catalog');
    $parfumHref = $parfumCategory ? route('category.show', $parfumCategory->slug) : route('catalog');
    $demoImages = [
        'hero' => '/images/storefront/abaya-hero.webp',
        'abaya' => '/images/storefront/abaya-editorial.webp',
        'fabric' => '/images/storefront/abaya-fabric.webp',
        'perfume' => '/images/storefront/perfume-rocks.webp',
        'scent' => '/images/storefront/perfume-still-life.webp',
    ];
    $heroPhoto = $heroPiece?->coverUrl() ?: $demoImages['hero'];
    $abayaCategoryPhoto = $abayaCategory?->coverUrl() ?: $demoImages['abaya'];
    $perfumeCategoryPhoto = $parfumCategory?->coverUrl() ?: $demoImages['perfume'];
@endphp

<x-storefront.layout :dark-header="true" :categories="$categories">
    {{-- 1. HERO ÉDITORIAL ASYMÉTRIQUE (Noir profond #0A0A0A) --}}
    <section class="relative bg-[#0A0A0A] text-[#F8F6F1] overflow-hidden">
        <div class="editorial-container py-12 sm:py-16 lg:py-24">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-8">
                {{-- Colonne typographique (mord légèrement sur le visuel en desktop) --}}
                <div class="relative z-10 order-2 lg:order-1 lg:col-span-6 lg:col-start-1 lg:row-start-1 lg:pr-8">
                    <p data-gsap-hero-line class="editorial-kicker text-[#D4AF7C]">
                        Campagne 01 · Cotonou &amp; Sur-Mesure
                    </p>

                    <h1 class="mt-5 editorial-display text-[clamp(2.75rem,7vw,5.75rem)] text-[#F8F6F1]">
                        <span data-gsap-hero-line class="block">L’allure</span>
                        <span data-gsap-hero-line class="block italic font-light text-[#D4AF7C]">silencieuse.</span>
                    </h1>

                    <p data-gsap-hero-line class="mt-6 max-w-md text-sm sm:text-base leading-relaxed text-white/70">
                        Des abayas taillées comme des pièces d’architecture fluide et des extraits de parfum pensés comme une seconde peau.
                    </p>

                    <div data-gsap-hero-line class="mt-10 flex flex-wrap items-center gap-8">
                        <a href="{{ route('catalog') }}" class="editorial-link text-[#F8F6F1] hover:text-[#D4AF7C]">
                            <span>Découvrir la collection</span>
                            <span aria-hidden="true">→</span>
                        </a>

                        <a href="{{ $parfumHref }}" class="editorial-link text-white/65 hover:text-[#D4AF7C]">
                            <span>Haute Parfumerie</span>
                        </a>
                    </div>

                    @if ($heroPiece)
                        <div data-gsap-hero-line class="mt-12 hidden lg:flex items-center gap-4 border-t border-white/10 pt-6 max-w-sm">
                            <span class="editorial-kicker text-[10px] text-white/45">Pièce d’ouverture</span>
                            <a href="{{ route('product.show', $heroPiece->slug) }}" class="text-xs text-[#F8F6F1] hover:text-[#D4AF7C] transition-colors">
                                {{ $heroPiece->title }} →
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Cadre photographique principal (LCP eager) --}}
                <div class="relative order-1 lg:order-2 lg:col-span-7 lg:col-start-6 lg:row-start-1">
                    <div data-gsap-hero-media class="relative">
                        <x-storefront.photo-slot
                            :src="$heroPhoto"
                            :alt="$heroPiece?->title ?? 'Silhouette en abaya noire — visuel de présentation'"
                            ratio="aspect-[4/5] lg:aspect-[5/6]"
                            slot-code="PLANCHE 01 · HERO-01"
                            caption="Portrait éditorial en pied — Abaya soie de Médine en mouvement, lumière rasante sur décor minéral."
                            theme="dark"
                            :eager="true"
                            :width="1400"
                            :height="1680"
                        />
                        <div class="pointer-events-none hidden lg:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#0A0A0A]/80 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. MANIFESTE & SAVOIR-FAIRE (Ivoire noble #F8F6F1) --}}
    <section class="bg-[#F8F6F1] text-[#0A0A0A] py-24 sm:py-28 lg:py-36">
        <div class="editorial-container">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">
                <div data-gsap-reveal class="lg:col-span-5">
                    <x-storefront.photo-slot
                        :src="$demoImages['fabric']"
                        alt="Gros plan sur les broderies et le tombé du tissu"
                        ratio="aspect-[4/5]"
                        slot-code="PLANCHE 02 · CRAFT-01"
                        caption="Macro atelier — Broderie ton sur ton, passementerie fine et fluidité du crêpe de soie."
                        theme="light"
                    />
                </div>

                <div data-gsap-reveal class="lg:col-span-6 lg:col-start-7">
                    <p class="editorial-kicker text-[#6E685F]">01 / La Signature</p>

                    <h2 class="mt-5 editorial-title text-3xl sm:text-5xl lg:text-[3.35rem] text-[#0A0A0A]">
                        Une élégance qui ne cherche jamais à convaincre par l’excès.
                    </h2>

                    <p class="mt-6 max-w-xl text-sm sm:text-base leading-relaxed text-[#6E685F]">
                        Chez Sarahluxury ABAYA, chaque pièce naît de la retenue : un tombé net qui accompagne la démarche, des matières respirantes adaptées aux climats chauds, et des finitions intérieures aussi soignées que le drapé visible.
                    </p>

                    <div class="mt-10 grid grid-cols-1 gap-6 border-t border-[#0A0A0A]/12 pt-8 sm:grid-cols-2">
                        <div>
                            <p class="editorial-kicker text-[10px] text-[#0A0A0A]">Matières nobles</p>
                            <p class="mt-2 text-sm leading-relaxed text-[#6E685F]">
                                Soie de Médine sélectionnée, crêpe fluide et lin lavé au tombé architectural.
                            </p>
                        </div>
                        <div>
                            <p class="editorial-kicker text-[10px] text-[#0A0A0A]">Justesse des longueurs</p>
                            <p class="mt-2 text-sm leading-relaxed text-[#6E685F]">
                                Coupes étudiées du 52 au 60 avec ajustement atelier sur simple demande.
                            </p>
                        </div>
                    </div>

                    <div class="mt-10">
                        <a href="{{ route('pages.maison') }}" class="editorial-link text-[#0A0A0A] hover:text-[#B89362]">
                            <span>Lire l’histoire de la Maison</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. DIPTYQUE ASYMÉTRIQUE DES UNIVERS (Abayas & Parfumerie) --}}
    <section class="bg-[#ECE7DD]/55 border-y border-[#0A0A0A]/10 py-24 lg:py-32">
        <div class="editorial-container">
            <div data-gsap-reveal class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="editorial-kicker text-[#6E685F]">02 / Deux Univers</p>
                    <h2 class="mt-3 editorial-title text-3xl sm:text-5xl text-[#0A0A0A]">
                        Le geste et le sillage
                    </h2>
                </div>
                <a href="{{ route('catalog') }}" class="editorial-link text-[#0A0A0A] hover:text-[#B89362]">
                    <span>Voir tout le catalogue</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div data-gsap-stagger-group class="mt-14 grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-10">
                {{-- Univers 1 : Abayas (proportion majeure 7 cols) --}}
                <div data-gsap-stagger-item class="lg:col-span-7">
                    <a href="{{ $abayaHref }}" class="group block">
                        <x-storefront.photo-slot
                            :src="$abayaCategoryPhoto"
                            :alt="$abayaCategory?->name ?? 'Abayas Couture'"
                            ratio="aspect-[4/5]"
                            slot-code="PLANCHE 03 · UNIV-ABAYA"
                            caption="Campagne Abayas Couture — Silhouette élancée, manches drapées, lumière naturelle d’atelier."
                            theme="light"
                        />
                        <div class="mt-5 flex items-baseline justify-between gap-4 border-b border-[#0A0A0A]/15 pb-5">
                            <div>
                                <p class="editorial-kicker text-[10px] text-[#6E685F]">Vestiaire</p>
                                <h3 class="mt-1 font-serif text-3xl sm:text-4xl text-[#0A0A0A] group-hover:text-[#B89362] transition-colors">
                                    {{ $abayaCategory?->name ?? 'Abayas Couture' }}
                                </h3>
                            </div>
                            <span class="editorial-kicker text-[10px] text-[#0A0A0A]">Explorer →</span>
                        </div>
                    </a>
                </div>

                {{-- Univers 2 : Haute Parfumerie (proportion décalée 5 cols) --}}
                <div data-gsap-stagger-item class="lg:col-span-5 lg:pt-24">
                    <a href="{{ $parfumHref }}" class="group block">
                        <x-storefront.photo-slot
                            :src="$perfumeCategoryPhoto"
                            :alt="$parfumCategory?->name ?? 'Haute Parfumerie'"
                            ratio="aspect-[3/4]"
                            slot-code="PLANCHE 04 · UNIV-PARFUM"
                            caption="Nature morte sensorielle — Flacon ambré posé sur pierre brute, reflets chauds."
                            theme="light"
                        />
                        <div class="mt-5 flex items-baseline justify-between gap-4 border-b border-[#0A0A0A]/15 pb-5">
                            <div>
                                <p class="editorial-kicker text-[10px] text-[#6E685F]">Olfactif</p>
                                <h3 class="mt-1 font-serif text-3xl sm:text-4xl text-[#0A0A0A] group-hover:text-[#B89362] transition-colors">
                                    {{ $parfumCategory?->name ?? 'Haute Parfumerie' }}
                                </h3>
                            </div>
                            <span class="editorial-kicker text-[10px] text-[#0A0A0A]">Explorer →</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. SÉLECTION PIÈCES PHARES (Composition éditoriale non uniforme) --}}
    <section class="bg-[#F8F6F1] py-24 lg:py-36">
        <div class="editorial-container">
            <div data-gsap-reveal class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <p class="editorial-kicker text-[#6E685F]">03 / Sélection Choisie</p>
                    <h2 class="mt-3 editorial-title text-3xl sm:text-5xl text-[#0A0A0A]">
                        Pièces de la saison
                    </h2>
                </div>
                <div class="lg:col-span-5 lg:text-right">
                    <p class="text-sm leading-relaxed text-[#6E685F]">
                        Chaque pièce est produite en série limitée afin de préserver la tenue des coupes et la rareté des étoffes.
                    </p>
                </div>
            </div>

            @if ($featuredPieces->isNotEmpty())
                <div data-gsap-stagger-group class="mt-14 grid grid-cols-1 gap-y-14 gap-x-8 lg:grid-cols-12">
                    @if ($heroPiece)
                        <div data-gsap-stagger-item class="lg:col-span-6">
                            <x-storefront.piece-card :article="$heroPiece" ratio="aspect-[4/5]" />
                        </div>
                    @endif

                    @if ($secondaryPieces->isNotEmpty())
                        <div class="grid grid-cols-1 gap-y-12 gap-x-8 sm:grid-cols-2 lg:col-span-6 lg:pt-14">
                            @foreach ($secondaryPieces as $index => $piece)
                                <div data-gsap-stagger-item class="{{ $index === 2 ? 'sm:col-span-2 lg:max-w-sm' : '' }}">
                                    <x-storefront.piece-card :article="$piece" ratio="aspect-[3/4]" />
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                {{-- Cadres éditoriaux calibrés tant que le catalogue Filament est en attente de publication --}}
                <div data-gsap-stagger-group class="mt-14 grid grid-cols-1 gap-8 md:grid-cols-12">
                    <div data-gsap-stagger-item class="md:col-span-5">
                        <x-storefront.photo-slot
                            :src="$demoImages['hero']"
                            alt="Abaya Signature — Planche 01"
                            ratio="aspect-[3/4]"
                            slot-code="LOOK 01 · CATALOGUE"
                            caption="Première pièce phare publiée depuis l’espace Administration → Articles."
                            theme="light"
                        />
                    </div>
                    <div data-gsap-stagger-item class="md:col-span-4 md:pt-12">
                        <x-storefront.photo-slot
                            :src="$demoImages['abaya']"
                            alt="Abaya Kimono ou Cape — Planche 02"
                            ratio="aspect-[3/4]"
                            slot-code="LOOK 02 · CATALOGUE"
                            caption="Deuxième silhouette mise en avant — Vue de dos ou détail manche."
                            theme="light"
                        />
                    </div>
                    <div data-gsap-stagger-item class="md:col-span-3 md:pt-24">
                        <x-storefront.photo-slot
                            :src="$demoImages['perfume']"
                            alt="Extrait de Parfum — Planche 03"
                            ratio="aspect-[3/4]"
                            slot-code="LOOK 03 · PARFUM"
                            caption="Extrait signature ou brume de soie — Flacon & étui."
                            theme="light"
                        />
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 5. IMMERSION HAUTE PARFUMERIE (Clair-Obscur #0A0A0A) --}}
    <section class="bg-[#0A0A0A] text-[#F8F6F1] py-24 lg:py-36">
        <div class="editorial-container">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div data-gsap-reveal class="lg:col-span-6">
                    <x-storefront.photo-slot
                        :src="$demoImages['scent']"
                        alt="Composition olfactive Sarahluxury — Oud, Ambre et Musc"
                        ratio="aspect-[4/5] lg:aspect-[5/6]"
                        slot-code="PLANCHE 05 · SCENT-01"
                        caption="Clair-obscur olfactif — Verre fumé, bois de oud, résine d’ambre et étoffe sombre."
                        theme="dark"
                    />
                </div>

                <div data-gsap-reveal class="lg:col-span-5 lg:col-start-8">
                    <p class="editorial-kicker text-[#D4AF7C]">04 / Architecture Olfactive</p>

                    <h2 class="mt-4 editorial-display text-4xl sm:text-5xl lg:text-6xl text-[#F8F6F1]">
                        Le sillage comme dernière étoffe.
                    </h2>

                    <p class="mt-6 text-sm sm:text-base leading-relaxed text-white/65">
                        Conçus pour dialoguer avec les fibres naturelles, nos extraits privilégient la tenue lente et la profondeur sans lourdeur.
                    </p>

                    <dl class="mt-10 divide-y divide-white/12 border-y border-white/12">
                        <div class="flex items-baseline justify-between gap-6 py-4">
                            <dt class="editorial-kicker text-[10px] text-[#D4AF7C]">Tête</dt>
                            <dd class="text-sm text-white/85 text-right">Bergamote noire, safran sec, cardamome</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-6 py-4">
                            <dt class="editorial-kicker text-[10px] text-[#D4AF7C]">Cœur</dt>
                            <dd class="text-sm text-white/85 text-right">Rose de Taïf, encens oliban, iris poudré</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-6 py-4">
                            <dt class="editorial-kicker text-[10px] text-[#D4AF7C]">Fond</dt>
                            <dd class="text-sm text-white/85 text-right">Oud doux, ambre gris, santal lacté</dd>
                        </div>
                    </dl>

                    <div class="mt-10">
                        <a href="{{ $parfumHref }}" class="editorial-link text-[#F8F6F1] hover:text-[#D4AF7C]">
                            <span>Explorer les sillages</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. CONFIANCE & CONCIERGERIE PRIVÉE (#F8F6F1) --}}
    <section class="bg-[#F8F6F1] text-[#0A0A0A] py-24 lg:py-32">
        <div class="editorial-container">
            <div data-gsap-reveal class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <p class="editorial-kicker text-[#6E685F]">05 / Service Maison</p>
                    <h2 class="mt-3 editorial-title text-3xl sm:text-4xl text-[#0A0A0A]">
                        Un accompagnement à la mesure de chaque pièce.
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-10 sm:grid-cols-3 lg:col-span-8">
                    <div class="border-t border-[#0A0A0A]/15 pt-6">
                        <span class="font-serif text-2xl text-[#B89362]">I.</span>
                        <h3 class="mt-3 text-sm font-medium tracking-wide uppercase">Ajustement atelier</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#6E685F]">
                            Conseil personnalisé sur la stature et ajustement de longueur avant expédition.
                        </p>
                    </div>

                    <div class="border-t border-[#0A0A0A]/15 pt-6">
                        <span class="font-serif text-2xl text-[#B89362]">II.</span>
                        <h3 class="mt-3 text-sm font-medium tracking-wide uppercase">Livraison soignée</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#6E685F]">
                            Écrin maison, papier de soie parfumé et remise en main propre à Cotonou ou expédition suivie.
                        </p>
                    </div>

                    <div class="border-t border-[#0A0A0A]/15 pt-6">
                        <span class="font-serif text-2xl text-[#B89362]">III.</span>
                        <h3 class="mt-3 text-sm font-medium tracking-wide uppercase">Conciergerie directe</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#6E685F]">
                            Échangez directement sur WhatsApp pour vérifier une teinte, une disponibilité ou une note olfactive.
                        </p>
                    </div>
                </div>
            </div>

            <div data-gsap-reveal class="mt-16 flex flex-col items-start justify-between gap-6 border-t border-[#0A0A0A]/15 pt-10 sm:flex-row sm:items-center">
                <p class="font-serif text-2xl sm:text-3xl italic text-[#0A0A0A]">
                    Besoin d’un conseil privé sur une coupe ou un parfum ?
                </p>
                <a
                    href="{{ \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, je souhaite un conseil personnalisé.') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 bg-[#0A0A0A] px-7 py-4 text-xs font-medium tracking-[0.2em] uppercase text-[#F8F6F1] transition-colors hover:bg-[#141311] hover:text-[#D4AF7C]"
                >
                    <span>Contacter la conciergerie</span>
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
</x-storefront.layout>
