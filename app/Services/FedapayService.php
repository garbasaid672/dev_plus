<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Intégration FedaPay (redirection hébergée).
 *
 * Les clés API sont volontairement laissées vides dans .env pour l'instant :
 * renseigner FEDAPAY_* puis adapter les chemins marqués TODO à la documentation
 * du compte FedaPay utilisé (URL de redirection, statut « approuvé »).
 */
class FedapayService
{
    /**
     * Crée la transaction chez FedaPay et retourne l'URL de la page de paiement hébergée.
     */
    public function startPayment(Order $order): string
    {
        $secretKey = $this->secretKey();

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->post($this->baseUrl().'/transactions', [
                    'amount' => (int) $order->total_amount,
                    'currency' => ['iso' => 'XOF'],
                    'description' => 'Commande '.$order->order_number,
                    'reference' => $order->payment_reference,
                    'callback_url' => route('checkout.return'),
                    'customer' => array_filter([
                        'email' => $order->customer_email,
                        'phone_number' => $order->customer_phone !== null && $order->customer_phone !== ''
                            ? ['number' => $order->customer_phone, 'country' => 'BJ']
                            : null,
                    ]),
                ])
                ->throw();
        } catch (ConnectionException|RequestException $exception) {
            throw new RuntimeException('Le paiement FedaPay n\'a pas pu être initié.', previous: $exception);
        }

        // TODO (API) : adapter le chemin exact de l'URL hébergée dans la réponse FedaPay.
        $url = $response->json('transaction.url')
            ?? $response->json('url')
            ?? $response->json('v1/url');

        if (! is_string($url) || $url === '') {
            throw new RuntimeException('L\'URL de paiement FedaPay est introuvable dans la réponse.');
        }

        return $url;
    }

    /**
     * Relit le statut réel d'une transaction chez FedaPay (confirmation serveur à serveur).
     *
     * @return array<string, mixed>
     */
    public function fetchTransaction(string $reference): array
    {
        try {
            $response = Http::withToken($this->secretKey())
                ->acceptJson()
                ->get($this->baseUrl().'/transactions/'.$reference)
                ->throw();
        } catch (ConnectionException|RequestException $exception) {
            throw new RuntimeException('La vérification FedaPay a échoué.', previous: $exception);
        }

        $transaction = $response->json('transaction') ?? $response->json();

        return is_array($transaction) ? $transaction : [];
    }

    private function secretKey(): string
    {
        $secretKey = config('services.fedapay.secret_key');

        if (! is_string($secretKey) || trim($secretKey) === '') {
            throw new RuntimeException('Les clés API FedaPay ne sont pas encore renseignées (.env : FEDAPAY_SECRET_KEY).');
        }

        return $secretKey;
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.fedapay.base_url', 'https://api.fedapay.com/v1'), '/');
    }
}
