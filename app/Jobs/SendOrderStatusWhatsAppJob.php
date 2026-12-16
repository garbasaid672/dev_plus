<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\WhatsAppCloudApiException;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderStatusWhatsAppJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    /** @var list<int> */
    public array $backoff = [5, 30, 120];

    public int $timeout = 60;

    public int $uniqueFor = 3600;

    /** @var array<string, string> */
    private const STATUS_MESSAGES = [
        'processing' => 'Votre commande %s est en préparation dans notre atelier.',
        'shipped' => 'Votre commande %s a été expédiée. Merci de votre patience !',
        'completed' => 'Votre commande %s est terminée. Merci pour votre confiance !',
        'cancelled' => 'Votre commande %s a été annulée. Contactez-nous pour plus d\'informations.',
    ];

    public function __construct(
        public readonly int $orderId,
        public readonly string $status,
    ) {}

    public function uniqueId(): string
    {
        return 'order-status-whatsapp-'.$this->orderId.'-'.$this->status;
    }

    public function handle(WhatsAppCloudApiService $whatsApp): void
    {
        $order = Order::query()->find($this->orderId);

        if (! $order instanceof Order) {
            return;
        }

        $template = self::STATUS_MESSAGES[$this->status] ?? null;
        $phone = preg_replace('/\D+/', '', (string) $order->customer_phone);

        if (
            $template === null
            || $order->source !== 'whatsapp'
            || ! is_string($phone)
            || $phone === ''
        ) {
            return;
        }

        $total = $this->totalLabel($order);

        $text = sprintf($template, $order->order_number)
            .($total !== null ? " Montant : {$total}." : '');

        $whatsApp->sendText($phone, "Bonjour {$order->customer_name}, {$text} — Sarahluxury ABAYA");
    }

    private function totalLabel(Order $order): ?string
    {
        $amount = (float) $order->total_amount;

        return $amount > 0
            ? number_format($amount, 0, ',', ' ').' FCFA'
            : null;
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Order status WhatsApp notification reached terminal failure.', [
            'order_id' => $this->orderId,
            'status' => $this->status,
            'exception' => $exception instanceof WhatsAppCloudApiException
                ? $exception->getMessage()
                : ($exception?->getMessage() ?: 'Unknown error.'),
        ]);
    }
}
