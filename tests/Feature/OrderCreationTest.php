<?php

namespace Tests\Feature;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use App\Services\WithdrawalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_number_is_generated_and_total_is_recalculated_from_items(): void
    {
        $article = $this->makePublishedArticle(price: 65000);

        $order = Order::create([
            'customer_name' => 'Awa Cliente',
            'customer_phone' => '2290100000000',
            'status' => 'pending',
            'source' => 'whatsapp',
        ]);

        $this->assertTrue(filled($order->order_number));
        $this->assertStringStartsWith('CMD-', $order->order_number);

        $item = $order->orderItems()->create([
            'article_id' => $article->id,
            'variant_label' => 'Taille M',
            'quantity' => 2,
            'unit_price' => 65000,
        ]);

        $this->assertSame('130000.00', (string) $order->refresh()->total_amount);

        $item->update(['quantity' => 1]);

        $this->assertSame('65000.00', (string) $order->refresh()->total_amount);

        $item->delete();

        $this->assertSame('0.00', (string) $order->refresh()->total_amount);
    }

    public function test_completed_order_feeds_available_withdrawal_balance(): void
    {
        $article = $this->makePublishedArticle(price: 42000);

        $order = Order::create([
            'customer_name' => 'Awa Cliente',
            'status' => 'completed',
            'source' => 'whatsapp',
        ]);

        $order->orderItems()->create([
            'article_id' => $article->id,
            'quantity' => 1,
            'unit_price' => 42000,
        ]);

        $this->assertSame(42000, app(WithdrawalService::class)->getAvailableBalance());
    }

    public function test_whatsapp_message_converts_to_a_prefilled_order_form(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $message = Message::create([
            'sender_name' => 'Awa Cliente',
            'body' => 'Bonjour, je veux une abaya taille M.',
            'source' => 'whatsapp',
            'external_id' => 'wamid.test-1',
            'conversation_id' => '2290100000000',
            'status' => Message::STATUS_REPLIED,
        ]);

        $response = $this->actingAs($admin)
            ->get(OrderResource::getUrl('create', ['message' => $message->getKey()]));

        $response->assertOk()
            ->assertSee('Awa Cliente')
            ->assertSee('2290100000000');
    }

    public function test_order_created_from_a_message_is_linked_to_it(): void
    {
        $message = Message::create([
            'sender_name' => 'Awa Cliente',
            'body' => 'Bonjour, je veux une abaya taille M.',
            'source' => 'whatsapp',
            'external_id' => 'wamid.test-2',
            'conversation_id' => '2290100000000',
            'status' => Message::STATUS_REPLIED,
        ]);

        $order = Order::create([
            'customer_name' => $message->sender_name,
            'customer_phone' => $message->conversation_id,
            'status' => 'pending',
            'source' => 'whatsapp',
            'message_id' => $message->getKey(),
            'notes' => $message->body,
        ]);

        $this->assertTrue($message->orders()->whereKey($order->getKey())->exists());
        $this->assertTrue($order->message->is($message));
    }

    public function test_guest_cannot_access_order_creation_page(): void
    {
        $this->get(OrderResource::getUrl('create'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    private function makePublishedArticle(float $price): Article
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
            'price' => $price,
            'content' => 'Détails atelier.',
            'status' => 'published',
            'published_at' => now(),
            'variants' => [
                ['label' => 'Taille M', 'sku' => 'NOUR-M', 'in_stock' => true],
            ],
        ]);
    }
}
