<x-storefront.layout
    :title="'Commande — '.$article->title"
    :categories="$categories"
>
    <section class="editorial-container py-16">
        <h1 class="editorial-title text-4xl">Finaliser la commande</h1>

        <div class="mt-8 grid gap-10 lg:grid-cols-12">
            <div class="border border-black/10 p-6 lg:col-span-5">
                <p class="font-serif text-2xl">{{ $article->title }}</p>
                @if ($variant)
                    <p class="text-sm text-neutral-500">
                        {{ $variant['label'] }}@if ($variant['sku']) · Réf. {{ $variant['sku'] }} @endif
                    </p>
                @endif
                <p class="mt-4">Quantité : {{ $quantity }}</p>
                <p class="mt-2 text-sm text-neutral-500">
                    Sous-total : {{ number_format($total, 0, ',', ' ') }} FCFA
                </p>
                <p class="text-sm text-neutral-500">
                    Livraison : {{ number_format($shippingFee, 0, ',', ' ') }} FCFA
                </p>
                <p class="mt-4 border-t border-black/10 pt-4 text-xl font-medium">
                    Total : {{ number_format($totalWithShipping, 0, ',', ' ') }} FCFA
                </p>
            </div>

            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5 lg:col-span-7">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <input type="hidden" name="variant_label" value="{{ $variant['label'] ?? '' }}">
                <input type="hidden" name="quantity" value="{{ $quantity }}">

                @if ($errors->has('payment'))
                    <p role="alert" class="border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                        {{ $errors->first('payment') }}
                    </p>
                @endif

                <div>
                    <label for="customer_name" class="text-sm font-medium">Nom complet *</label>
                    <input id="customer_name" name="customer_name" type="text" required maxlength="255"
                           value="{{ old('customer_name') }}"
                           class="mt-1 w-full border border-black/20 px-3 py-2">
                    @error('customer_name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="customer_phone" class="text-sm font-medium">Téléphone *</label>
                        <input id="customer_phone" name="customer_phone" type="tel" required maxlength="30"
                               value="{{ old('customer_phone') }}" placeholder="+229 ..."
                               class="mt-1 w-full border border-black/20 px-3 py-2">
                        @error('customer_phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="customer_email" class="text-sm font-medium">E-mail (optionnel)</label>
                        <input id="customer_email" name="customer_email" type="email" maxlength="255"
                               value="{{ old('customer_email') }}"
                               class="mt-1 w-full border border-black/20 px-3 py-2">
                        @error('customer_email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="shipping_address" class="text-sm font-medium">Adresse de livraison *</label>
                    <textarea id="shipping_address" name="shipping_address" required maxlength="1000" rows="3"
                              class="mt-1 w-full border border-black/20 px-3 py-2">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="payment_method" class="text-sm font-medium">Moyen de paiement *</label>
                    <select id="payment_method" name="payment_method" required
                            class="mt-1 w-full border border-black/20 px-3 py-2">
                        <option value="">Choisir…</option>
                        <option value="mtn" @selected(old('payment_method') === 'mtn')>MTN MoMo</option>
                        <option value="moov" @selected(old('payment_method') === 'moov')>Moov Money</option>
                        <option value="celtiis" @selected(old('payment_method') === 'celtiis')>Celtiis Cash</option>
                        <option value="card" @selected(old('payment_method') === 'card')>Carte bancaire</option>
                    </select>
                    @error('payment_method') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full bg-black px-6 py-4 text-xs font-medium tracking-[0.2em] uppercase text-white transition-colors hover:bg-neutral-800">
                    Payer maintenant — {{ number_format($totalWithShipping, 0, ',', ' ') }} FCFA →
                </button>
                <p class="text-xs text-neutral-500">
                    Vous serez redirigé vers la page de paiement sécurisée FedaPay.
                </p>
            </form>
        </div>
    </section>
</x-storefront.layout>
