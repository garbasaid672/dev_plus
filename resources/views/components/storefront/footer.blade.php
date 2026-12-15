@props([
    'categories' => collect(),
])

<footer class="bg-[#0A0A0A] text-[#F8F6F1] border-t border-white/10">
    <div class="editorial-container pt-20 pb-12 lg:pt-28">
        <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:gap-10">
            {{-- Editorial signature --}}
            <div class="lg:col-span-5">
                <p class="editorial-kicker text-[#D4AF7C]">Maison de Couture &amp; Parfums</p>
                <h2 class="mt-4 font-serif text-3xl sm:text-4xl lg:text-5xl font-normal tracking-[0.06em] uppercase text-[#F8F6F1]">
                    Sarahluxury<br>Abaya
                </h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-white/65">
                    Silhouettes architecturales en soie de Médine, coupes fluides pensées pour le mouvement et sillages de haute parfumerie orientale.
                </p>
                <p class="mt-6 text-xs tracking-[0.16em] uppercase text-white/45">
                    {{ config('shop.location') }}
                </p>
            </div>

            {{-- Columns --}}
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-3 lg:col-span-7">
                <div>
                    <h3 class="editorial-kicker text-[10px] text-white/45">Collections</h3>
                    <ul class="mt-5 space-y-3 text-sm text-white/80">
                        <li>
                            <a href="{{ route('catalog') }}" class="transition-colors hover:text-[#D4AF7C]">
                                Toutes les pièces
                            </a>
                        </li>
                        @foreach ($categories->take(5) as $category)
                            <li>
                                <a href="{{ route('category.show', $category->slug) }}" class="transition-colors hover:text-[#D4AF7C]">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="editorial-kicker text-[10px] text-white/45">La Maison</h3>
                    <ul class="mt-5 space-y-3 text-sm text-white/80">
                        <li>
                            <a href="{{ route('pages.maison') }}" class="transition-colors hover:text-[#D4AF7C]">
                                Identité &amp; Vision
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pages.atelier') }}" class="transition-colors hover:text-[#D4AF7C]">
                                Sur-mesure &amp; Entretien
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pages.conciergerie') }}" class="transition-colors hover:text-[#D4AF7C]">
                                Livraison &amp; Conciergerie
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="editorial-kicker text-[10px] text-white/45">Conciergerie WhatsApp</h3>
                    <p class="mt-5 text-sm leading-relaxed text-white/70">
                        Accompagnement privé sur les coupes, longueurs et accords olfactifs.
                    </p>
                    <a
                        href="{{ \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, je souhaite échanger avec la conciergerie.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-5 inline-flex items-center gap-2 border-b border-[#D4AF7C]/70 pb-1 text-xs font-medium tracking-[0.16em] uppercase text-[#D4AF7C] transition-colors hover:border-[#F8F6F1] hover:text-[#F8F6F1]"
                    >
                        <span>{{ \App\Support\ShopHelper::whatsappDisplay() }}</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                    <p class="mt-3 text-xs text-white/45">
                        {{ config('shop.atelier_hours') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-16 flex flex-col gap-4 border-t border-white/10 pt-8 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} {{ config('shop.brand_name') }}. Tous droits réservés.</p>
            <p class="tracking-[0.18em] uppercase text-[10px]">
                Contemporary Oriental Editorial Luxury
            </p>
        </div>
    </div>
</footer>
