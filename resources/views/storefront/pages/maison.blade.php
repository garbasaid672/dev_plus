<x-storefront.layout
    title="La Maison"
    description="Découvrez l'identité, la philosophie de coupe et les matières nobles de Sarahluxury ABAYA."
    :dark-header="true"
    :categories="$categories"
>
    <section class="bg-[#0A0A0A] text-[#F8F6F1] py-20 sm:py-28">
        <div class="editorial-container">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <p class="editorial-kicker text-[#D4AF7C]">Identité &amp; Vision</p>
                    <h1 class="mt-5 editorial-display text-4xl sm:text-6xl lg:text-7xl">
                        La pudeur pensée comme une architecture en mouvement.
                    </h1>
                </div>
                <div class="lg:col-span-4">
                    <p class="text-sm leading-relaxed text-[#F8F6F1]/80">
                        Née du désir de conjuguer rigueur de coupe contemporaine, noblesse des étoffes orientales et art du sillage.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#F8F6F1] text-[#0A0A0A] py-20 sm:py-28">
        <div class="editorial-container">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6">
                    <x-storefront.photo-slot
                        :src="null"
                        alt="L'atelier Sarahluxury ABAYA"
                        ratio="aspect-[4/5]"
                        slot-code="MAISON · PORTRAIT"
                        caption="Portrait d’atelier — Étoffes drapées sur mannequin bois, lumière douce du matin."
                        theme="light"
                    />
                </div>

                <div class="lg:col-span-5 lg:col-start-8 space-y-6">
                    <p class="editorial-kicker text-[#6E685F]">Notre Approche</p>
                    <h2 class="editorial-title text-3xl sm:text-4xl">
                        Moins de bruit, plus de justesse.
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-[#6E685F]">
                        Nous refusons la surcharge ornementale. Chaque abaya Sarahluxury repose sur l’équilibre entre l’aisance des épaules, la fluidité de la soie de Médine et la sobriété de détails pensés pour durer.
                    </p>
                    <p class="text-sm sm:text-base leading-relaxed text-[#6E685F]">
                        À ce vestiaire répond une ligne de parfumerie choisie pour s’accorder aux fibres : des accords ambrés, boisés et floraux qui évoluent avec la peau tout au long de la journée.
                    </p>

                    <div class="pt-4">
                        <a href="{{ route('catalog') }}" class="editorial-link text-[#0A0A0A]">
                            <span>Découvrir les collections</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-storefront.layout>
