<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Order;
use App\Services\FedapayService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create(Request $request): View
    {
        [$article, $variant, $quantity, $unitPrice] = $this->resolveItem($request);

        $shippingFee = $this->shippingFee();

        return view('checkout.create', [
            'article' => $article,
            'variant' => $variant,
            'quantity' => $quantity,
            'unitPrice' => $unitPrice,
            'total' => $unitPrice * $quantity,
            'shippingFee' => $shippingFee,
            'totalWithShipping' => $unitPrice * $quantity + $shippingFee,
            'categories' => $article->category ? collect([$article->category]) : collect(),
        ]);
    }

    public function store(Request $request, FedapayService $fedapay): RedirectResponse
    {
        $data = $request->validate([
            'article_id' => ['required', 'integer'],
            'variant_label' => ['nullable', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:mtn,moov,celtiis,card'],
        ]);

        [$article, $variant, $quantity, $unitPrice] = $this->resolveItem($request);

        $shippingFee = $this->shippingFee();

        $order = DB::transaction(function () use (
            $data,
            $article,
            $variant,
            $quantity,
            $unitPrice,
            $shippingFee,
        ): Order {
            $order = Order::create([
                ...$data,
                'status' => 'pending',
                'source' => 'site',
                'payment_status' => Order::PAYMENT_UNPAID,
                'payment_reference' => 'FDP-'.now()->format('Ymd').'-'.strtoupper(Str::random(8)),
                'shipping_fee' => $shippingFee,
                'total_amount' => 0,
            ]);

            $order->orderItems()->create([
                'article_id' => $article->id,
                'variant_label' => $variant['label'] ?? null,
                'variant_sku' => $variant['sku'] ?? null,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ]);

            // Les lignes ont forcé le sous-total en base ; on relit avant d'ajouter la livraison.
            $order->forceFill([
                'total_amount' => (float) $order->refresh()->total_amount + $shippingFee,
            ])->saveQuietly();

            return $order->refresh();
        });

        session(['checkout_reference' => $order->payment_reference]);

        try {
            $paymentUrl = $fedapay->startPayment($order);
        } catch (RuntimeException) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment' => 'Le paiement en ligne est momentanément indisponible. Merci de réessayer plus tard ou de commander sur WhatsApp.',
                ]);
        }

        return redirect()->away($paymentUrl);
    }

    public function return(Request $request): View
    {
        $reference = $request->query('payment_reference')
            ?? $request->query('reference')
            ?? session('checkout_reference');

        $order = is_string($reference)
            ? Order::query()->where('payment_reference', $reference)->first()
            : null;

        return view('checkout.return', [
            'order' => $order,
            'categories' => collect(),
        ]);
    }

    /**
     * @return array{0: Article, 1: array{label: string, group: ?string, price: ?float, sku: ?string, in_stock: bool}|null, 2: int, 3: float}
     */
    private function resolveItem(Request $request): array
    {
        $data = $request->validate([
            'article_id' => ['required', 'integer'],
            'variant_label' => ['nullable', 'string', 'max:120'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $article = Article::published()->with('category')->findOrFail($data['article_id']);
        $quantity = $data['quantity'] ?? 1;

        $variants = $article->normalizedVariants();

        $selected = collect($variants)->firstWhere('label', $data['variant_label'] ?? null);

        if ($selected !== null && ! $selected['in_stock']) {
            throw ValidationException::withMessages([
                'variant_label' => 'Cette option n\'est pas disponible.',
            ]);
        }

        $variant = $selected
            ?? collect($variants)->firstWhere('in_stock', true);

        if ($variants !== [] && $variant === null) {
            throw ValidationException::withMessages([
                'variant_label' => 'Cette option n\'est pas disponible.',
            ]);
        }

        $unitPrice = (float) ($article->price ?? $variant['price'] ?? 0);

        return [$article, $variant, $quantity, $unitPrice];
    }

    private function shippingFee(): float
    {
        return max(0.0, (float) config('shop.shipping_fee', 2000));
    }
}
