<x-storefront.layout
    title="Conciergerie &amp; Livraison"
    description="Contactez la conciergerie privée Sarahluxury ABAYA sur WhatsApp pour vos commandes, mesures et livraisons."
    :categories="$categories"
>
    <section class="bg-[#F8F6F1] text-[#0A0A0A] pt-16 pb-24 sm:pt-24">
        <div class="editorial-container">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <p class="editorial-kicker text-[#6E685F]">Service Privé</p>
                    <h1 class="mt-4 editorial-display text-4xl sm:text-6xl">
                        Conciergerie &amp; Livraison
                    </h1>
                    <p class="mt-6 max-w-lg text-sm sm:text-base leading-relaxed text-[#6E685F]">
                        Chaque cliente est accompagnée personnellement : vérification de coupe, recommandation olfactive ou organisation de livraison à Cotonou et à l’international.
                    </p>

                    <div class="mt-10 border-t border-[#0A0A0A]/12 pt-8 space-y-6">
                        <div>
                            <p class="editorial-kicker text-[10px] text-[#6E685F]">Ligne directe WhatsApp</p>
                            <a
                                href="{{ \App\Support\ShopHelper::whatsappUrl('Bonjour Sarahluxury ABAYA, je souhaite contacter la conciergerie.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-2 inline-flex items-center gap-3 font-serif text-3xl text-[#0A0A0A] hover:text-[#B89362] transition-colors"
                            >
                                <span>{{ \App\Support\ShopHelper::whatsappDisplay() }}</span>
                                <span aria-hidden="true" class="text-xl">↗</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 pt-2">
                            <div>
                                <p class="editorial-kicker text-[10px] text-[#6E685F]">Horaires d’atelier</p>
                                <p class="mt-2 text-sm text-[#0A0A0A]">{{ config('shop.atelier_hours') }}</p>
                            </div>
                            <div>
                                <p class="editorial-kicker text-[10px] text-[#6E685F]">Localisation</p>
                                <p class="mt-2 text-sm text-[#0A0A0A]">{{ config('shop.location') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FAQ interactive Alpine.js --}}
                <div class="lg:col-span-6" x-data="{ openItem: 0 }">
                    <p class="editorial-kicker text-[#6E685F] mb-4">Questions fréquentes</p>
                    <div class="divide-y divide-[#0A0A0A]/12 border-y border-[#0A0A0A]/12">
                        @php
                            $faqs = [
                                [
                                    'q' => 'Comment réserver ou commander une pièce ?',
                                    'a' => 'Sélectionnez votre pièce et votre variante (taille ou contenance) sur sa fiche dédiée, puis cliquez sur « Commander / Réserver sur WhatsApp ». Le message pré-rempli transmet directement votre choix à notre conciergerie.',
                                ],
                                [
                                    'q' => 'Puis-je demander un ajustement de longueur ?',
                                    'a' => 'Oui. Indiquez simplement votre stature ou la longueur souhaitée lors de l’échange avec notre conseillère afin que l’atelier ajuste l’ourlet avant l’envoi.',
                                ],
                                [
                                    'q' => 'Quels sont les délais de livraison ?',
                                    'a' => 'À Cotonou, les pièces en stock sont livrées sous 24 à 48 heures. Pour les commandes avec retouche ou les expéditions internationales, un délai précis vous est confirmé dès la validation.',
                                ],
                                [
                                    'q' => 'Proposez-vous des coffrets cadeaux pour les parfums ?',
                                    'a' => 'Chaque création de haute parfumerie et chaque abaya est remise dans un écrin soigné, prêt à offrir, avec possibilité d’ajouter un mot manuscrit sur demande.',
                                ],
                            ];
                        @endphp

                        @foreach ($faqs as $idx => $faq)
                            <div>
                                <button
                                    type="button"
                                    @click="openItem = openItem === {{ $idx }} ? null : {{ $idx }}"
                                    :aria-expanded="(openItem === {{ $idx }}).toString()"
                                    class="flex w-full items-center justify-between gap-4 py-5 text-left"
                                >
                                    <span class="font-serif text-xl sm:text-2xl text-[#0A0A0A]">{{ $faq['q'] }}</span>
                                    <span class="text-lg text-[#6E685F]" x-text="openItem === {{ $idx }} ? '−' : '+'">+</span>
                                </button>
                                <div x-show="openItem === {{ $idx }}" x-cloak class="pb-5 text-sm leading-relaxed text-[#6E685F]">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-storefront.layout>
