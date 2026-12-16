<?php

namespace Tests\Feature;

use App\Jobs\SendOrderStatusWhatsAppJob;
use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrderStatusNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_whatsapp_order_status_change_pushes_notification_job(): void
    {
        Queue::fake();

        $order = $this->makeOrder(source: 'whatsapp');

        $order->update(['status' => 'shipped']);

        Queue::assertPushed(
            SendOrderStatusWhatsAppJob::class,
            fn (SendOrderStatusWhatsAppJob $job): bool => $job->orderId === $order->id
                && $job->status === 'shipped',
        );
    }

    public function test_manual_order_does_not_send_whatsapp_notification(): void
    {
        Queue::fake();

        $order = $this->makeOrder(source: 'manuel');

        $order->update(['status' => 'shipped']);

        Queue::assertPushed(SendOrderStatusWhatsAppJob::class);
        // Le job est poussé mais sort immédiatement sans appel HTTP pour les commandes manuelles.
        Http::fake();

        (new SendOrderStatusWhatsAppJob($order->id, 'shipped'))
            ->handle(app(WhatsAppCloudApiService::class));

        Http::assertNothingSent();
    }

    public function test_job_sends_whatsapp_message_with_order_number_and_total(): void
    {
        Http::fake([
            '*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);

        config([
            'services.whatsapp.access_token' => 'test-token',
            'services.whatsapp.phone_number_id' => '1234567890',
            'services.whatsapp.graph_api_version' => 'v23.0',
        ]);

        $order = $this->makeOrder(source: 'whatsapp');

        (new SendOrderStatusWhatsAppJob($order->id, 'shipped'))
            ->handle(app(WhatsAppCloudApiService::class));

        $expectedPhone = preg_replace('/\D+/', '', (string) $order->customer_phone);

        Http::assertSent(function (Request $request) use ($order, $expectedPhone): bool {
            return str_contains($request->url(), '/1234567890/messages')
                && $request['to'] === $expectedPhone
                && str_contains((string) $request['text']['body'], $order->order_number)
                && str_contains((string) $request['text']['body'], '42 000 FCFA');
        });
    }

    private function makeOrder(string $source): Order
    {
        $category = Category::create([
            'name' => 'Abayas Couture',
            'slug' => 'abayas-couture',
            'is_active' => true,
        ]);

        $article = Article::create([
            'category_id' => $category->id,
            'title' => 'Abaya Nour',
            'slug' => 'abaya-nour',
            'price' => 42000,
            'content' => 'Détails atelier.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $order = Order::create([
            'customer_name' => 'Awa Cliente',
            'customer_phone' => '+229 01 00 00 000',
            'status' => 'pending',
            'source' => $source,
        ]);

        $order->orderItems()->create([
            'article_id' => $article->id,
            'quantity' => 1,
            'unit_price' => 42000,
        ]);

        return $order->refresh();
    }
}
