<x-storefront.layout
    title="Atelier &amp; Entretien"
    description="Guide des longueurs d'abayas, retouches sur mesure et conseils d'entretien des soies et parfums."
    :categories="$categories"
>
    <section class="bg-[#F8F6F1] text-[#0A0A0A] pt-16 pb-20 sm:pt-24">
        <div class="editorial-container">
            <div class="max-w-3xl">
                <p class="editorial-kicker text-[#6E685F]">Savoir-Faire</p>
                <h1 class="mt-4 editorial-display text-4xl sm:text-6xl">
                    Coupes, longueurs &amp; rituels d’entretien.
                </h1>
                <p class="mt-6 text-sm sm:text-base leading-relaxed text-[#6E685F]">
                    Une abaya révèle toute son allure lorsqu’elle effleure le cou-de-pied sans entraver le pas. Voici nos repères de stature pour choisir votre taille avec précision.
                </p>
            </div>

            {{-- Tableau repère des tailles --}}
            <div class="mt-14 border-y border-[#0A0A0A]/15">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-[#0A0A0A]/12 text-[10px] sm:text-[11px] tracking-[0.14em] sm:tracking-[0.2em] uppercase text-[#6E685F]">
                            <th class="py-4 pr-3 sm:pr-6 font-medium">Taille</th>
                            <th class="py-4 px-3 sm:px-6 font-medium">Longueur</th>
                            <th class="py-4 pl-3 sm:pl-6 font-medium">Stature conseillée</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0A0A0A]/10">
                        <tr>
                            <td class="py-4 pr-3 sm:pr-6 font-serif text-lg sm:text-xl">52</td>
                            <td class="py-4 px-3 sm:px-6 text-[#6E685F]">132 cm</td>
                            <td class="py-4 pl-3 sm:pl-6 text-[#6E685F]">1,55 m – 1,62 m</td>
                        </tr>
                        <tr>
                            <td class="py-4 pr-3 sm:pr-6 font-serif text-lg sm:text-xl">54</td>
                            <td class="py-4 px-3 sm:px-6 text-[#6E685F]">137 cm</td>
                            <td class="py-4 pl-3 sm:pl-6 text-[#6E685F]">1,63 m – 1,68 m</td>
                        </tr>
                        <tr>
                            <td class="py-4 pr-3 sm:pr-6 font-serif text-lg sm:text-xl">56</td>
                            <td class="py-4 px-3 sm:px-6 text-[#6E685F]">142 cm</td>
                            <td class="py-4 pl-3 sm:pl-6 text-[#6E685F]">1,69 m – 1,73 m</td>
                        </tr>
                        <tr>
                            <td class="py-4 pr-3 sm:pr-6 font-serif text-lg sm:text-xl">58</td>
                            <td class="py-4 px-3 sm:px-6 text-[#6E685F]">147 cm</td>
                            <td class="py-4 pl-3 sm:pl-6 text-[#6E685F]">1,74 m – 1,79 m</td>
                        </tr>
                        <tr>
                            <td class="py-4 pr-3 sm:pr-6 font-serif text-lg sm:text-xl">60</td>
                            <td class="py-4 px-3 sm:px-6 text-[#6E685F]">152 cm</td>
                            <td class="py-4 pl-3 sm:pl-6 text-[#6E685F]">1,80 m et plus</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Conseils d'entretien --}}
            <div class="mt-20 grid grid-cols-1 gap-10 md:grid-cols-2">
                <div class="border border-[#0A0A0A]/12 p-8 sm:p-10">
                    <p class="editorial-kicker text-[10px] text-[#B89362]">Entretien Textile</p>
                    <h2 class="mt-3 font-serif text-3xl text-[#0A0A0A]">Soie de Médine &amp; Crêpes</h2>
                    <ul class="mt-5 space-y-3 text-sm leading-relaxed text-[#6E685F]">
                        <li>• Lavage délicat à la main ou programme soie à froid (30 °C maximum).</li>
                        <li>• Séchage naturel sur cintre à l’abri du soleil direct pour préserver l’intensité des noirs et tons ivoire.</li>
                        <li>• Défroidissage à la vapeur douce sur l’envers plutôt qu’au fer direct.</li>
                    </ul>
                </div>

                <div class="border border-[#0A0A0A]/12 p-8 sm:p-10 bg-[#0A0A0A] text-[#F8F6F1]">
                    <p class="editorial-kicker text-[10px] text-[#D4AF7C]">Art du Sillage</p>
                    <h2 class="mt-3 font-serif text-3xl">Préserver vos extraits</h2>
                    <ul class="mt-5 space-y-3 text-sm leading-relaxed text-white/70">
                        <li>• Conservez vos flacons à l’abri de la chaleur et de la lumière directe.</li>
                        <li>• Vaporisez à une vingtaine de centimètres sur la doublure ou les points de pulsation sans frotter les poignets.</li>
                        <li>• Demandez conseil à notre conciergerie pour associer brume textile et extrait pur.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-storefront.layout>
