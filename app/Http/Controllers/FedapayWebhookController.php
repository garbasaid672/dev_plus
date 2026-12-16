<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\FedapayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FedapayWebhookController extends Controller
{
    public function __invoke(Request $request, FedapayService $fedapay): JsonResponse
    {
        // TODO (API) : vérifier la signature FedaPay (header + FEDAPAY_WEBHOOK_SECRET)
        // avant de faire confiance au payload, selon la documentation du compte utilisé.
        $payload = $request->json()->all();

        $reference = data_get($payload, 'transaction.reference')
            ?? data_get($payload, 'reference')
            ?? data_get($payload, 'transaction.id')
            ?? $request->input('reference');

        if (! is_string($reference) || $reference === '') {
            return response()->json(['received' => false, 'error' => 'missing_reference'], 422);
        }

        $order = Order::query()->where('payment_reference', $reference)->first();

        if (! $order instanceof Order) {
            return response()->json(['received' => false, 'error' => 'order_not_found'], 404);
        }

        // Double webhook : déjà payée, on ne refait rien (idempotence).
        if ($order->payment_status === Order::PAYMENT_PAID) {
            return response()->json(['received' => true]);
        }

        try {
            $transaction = $fedapay->fetchTransaction($reference);
        } catch (RuntimeException $exception) {
            Log::warning('Fedapay webhook transaction check failed.', [
                'order_id' => $order->getKey(),
                'reference' => $reference,
                'error' => $exception->getMessage(),
            ]);

            return response()->json(['received' => false, 'error' => 'provider_unavailable'], 502);
        }

        // TODO (API) : adapter les clés statut/montant exactes de la réponse FedaPay.
        $status = strtolower((string) (data_get($transaction, 'status') ?? ''));
        $amount = data_get($transaction, 'amount');

        $approved = in_array($status, ['approved', 'completed', 'success', 'paid'], true);
        $amountMatches = is_numeric($amount)
            && (int) $amount === (int) $order->total_amount;

        if ($approved && $amountMatches) {
            $order->forceFill([
                'payment_status' => Order::PAYMENT_PAID,
                'paid_at' => now(),
            ])->saveQuietly();
        } elseif ($status === 'failed' || $status === 'canceled' || $status === 'cancelled') {
            $order->forceFill(['payment_status' => Order::PAYMENT_FAILED])->saveQuietly();
        }

        return response()->json(['received' => true]);
    }
}
