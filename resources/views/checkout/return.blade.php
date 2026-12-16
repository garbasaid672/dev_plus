<x-storefront.layout
    title="Confirmation de commande"
    :categories="$categories"
>
    <section class="editorial-container py-16">
        <div class="mx-auto max-w-xl text-center">
            @if ($order?->payment_status === \App\Models\Order::PAYMENT_PAID)
                <h1 class="editorial-title text-4xl">Merci ! Votre commande est confirmée.</h1>
                <p class="mt-4 text-neutral-600">
                    Commande <strong>{{ $order->order_number }}</strong> — paiement reçu.
                    Notre conciergerie prépare votre pièce et vous tiendra informé sur WhatsApp.
                </p>
            @else
                <h1 class="editorial-title text-4xl">Confirmation du paiement en cours…</h1>
                <p class="mt-4 text-neutral-600">
                    Nous vérifions votre paiement auprès de FedaPay. Si le montant a bien été débité,
                    votre commande sera confirmée dans quelques instants.
                    En cas de doute, écrivez-nous sur WhatsApp.
                </p>
            @endif

            <a href="{{ route('catalog') }}" class="mt-8 inline-block border border-black px-6 py-3 text-xs font-medium tracking-[0.2em] uppercase">
                Retour au catalogue
            </a>
        </div>
    </section>
</x-storefront.layout>
