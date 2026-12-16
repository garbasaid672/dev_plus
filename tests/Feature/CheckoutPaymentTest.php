<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Services\FedapayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Mockery\MockInterface;
use Tests\TestCase;

class CheckoutPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_unpaid_order_with_server_total_and_redirects_to_fedapay(): void
    {
        config(['shop.shipping_fee' => 2000]);

        $article = $this->makePublishedArticle();

        $this->mock(FedapayService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('startPayment')
                ->once()
                ->andReturn('https://fedapay.test/pay/abc');
        });

        $response = $this->post(route('checkout.store'), $this->checkoutPayload($article));

        $response->assertRedirect('https://fedapay.test/pay/abc');

        $order = Order::sole();

        $this->assertSame('site', $order->source);
        $this->assertSame(Order::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame('mtn', $order->payment_method);
        $this->assertNotEmpty($order->payment_reference);
        $this->assertSame('2000.00', (string) $order->shipping_fee);
        // 65 000 (pièce) + 2 000 (livraison), recalculés côté serveur.
        $this->assertSame('67000.00', (string) $order->total_amount);
        $this->assertSame(1, $order->orderItems()->count());
    }

    public function test_checkout_rejects_out_of_stock_variant_without_creating_order(): void
    {
        config(['shop.shipping_fee' => 2000]);

        $article = $this->makePublishedArticle();

        $payload = $this->checkoutPayload($article);
        $payload['variant_label'] = 'Taille L'; // en rupture dans le fixture

        $this->post(route('checkout.store'), $payload)
            ->assertSessionHasErrors('variant_label');

        $this->assertSame(0, Order::count());
    }

    public function test_webhook_marks_order_paid_when_fedapay_confirms(): void
    {
        $order = $this->makeUnpaidOrder();

        $this->fakeFedapayTransaction(status: 'approved', amount: 67000);

        $this->postJson(route('payments.webhook'), ['reference' => 'FDP-TEST-1'])
            ->assertOk()
            ->assertJson(['received' => true]);

        $order->refresh();

        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_webhook_with_wrong_amount_does_not_mark_order_paid(): void
    {
        $order = $this->makeUnpaidOrder();

        $this->fakeFedapayTransaction(status: 'approved', amount: 1);

        $this->postJson(route('payments.webhook'), ['reference' => 'FDP-TEST-1'])
            ->assertOk();

        $this->assertSame(Order::PAYMENT_UNPAID, $order->refresh()->payment_status);
    }

    public function test_webhook_is_idempotent_on_double_delivery(): void
    {
        $order = $this->makeUnpaidOrder();

        $this->fakeFedapayTransaction(status: 'approved', amount: 67000);

        $this->postJson(route('payments.webhook'), ['reference' => 'FDP-TEST-1'])->assertOk();
        $firstPaidAt = $order->refresh()->paid_at;

        $this->postJson(route('payments.webhook'), ['reference' => 'FDP-TEST-1'])->assertOk();

        $this->assertSame(
            $firstPaidAt?->format('Y-m-d H:i:s'),
            $order->refresh()->paid_at?->format('Y-m-d H:i:s'),
        );
    }

    public function test_webhook_unknown_reference_returns_404(): void
    {
        $this->postJson(route('payments.webhook'), ['reference' => 'FDP-INCONNUE'])
            ->assertNotFound();
    }

    /**
     * @return array<string, mixed>
     */
    private function checkoutPayload(Article $article): array
    {
        return [
            'article_id' => $article->id,
            'variant_label' => 'Taille M',
            'quantity' => 1,
            'customer_name' => 'Awa Cliente',
            'customer_email' => 'awa@example.com',
            'customer_phone' => '+2290100000000',
            'shipping_address' => 'Rue 1, Cotonou',
            'payment_method' => 'mtn',
        ];
    }

    private function fakeFedapayTransaction(string $status, int $amount): void
    {
        config([
            'services.fedapay.secret_key' => 'test-secret',
            'services.fedapay.base_url' => 'https://api.fedapay.test/v1',
        ]);

        Http::fake([
            '*' => Http::response([
                'transaction' => ['status' => $status, 'amount' => $amount],
            ], 200),
        ]);
    }

    private function makeUnpaidOrder(): Order
    {
        $order = Order::create([
            'customer_name' => 'Awa Cliente',
            'customer_phone' => '+2290100000000',
            'status' => 'pending',
            'source' => 'site',
            'payment_status' => Order::PAYMENT_UNPAID,
            'payment_method' => 'mtn',
            'payment_reference' => 'FDP-TEST-1',
            'shipping_fee' => 2000,
            'total_amount' => 67000,
        ]);

        return $order;
    }

    private function makePublishedArticle(): Article
    {
        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        return Article::create([
            'category_id' => $category->id,
            'title' => 'Abaya Nour',
            'slug' => 'abaya-nour',
            'price' => 65000,
            'content' => 'Détails atelier.',
            'status' => 'published',
            'published_at' => now(),
            'variants' => [
                ['label' => 'Taille M', 'sku' => 'NOUR-M', 'in_stock' => true],
                ['label' => 'Taille L', 'sku' => 'NOUR-L', 'in_stock' => false],
            ],
        ]);
    }
}
