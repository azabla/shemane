<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockNotification;
use App\Models\WebhookEndpoint;
use App\Notifications\ProductBackInStockNotification;
use App\Services\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

/** Nothing leaves the application for a change that never happened. */
class QueuedWorkAfterCommitTest extends TestCase
{
    use RefreshDatabase;

    public static function connections(): array
    {
        return array_map(fn (string $name) => [$name], ['sync', 'database', 'beanstalkd', 'sqs', 'redis']);
    }

    #[DataProvider('connections')]
    public function test_every_queue_connection_waits_for_the_commit(string $connection): void
    {
        $this->assertTrue(config("queue.connections.{$connection}.after_commit"));
    }

    public function test_a_rolled_back_transition_tells_no_webhook(): void
    {
        Http::fake();
        $order = $this->orderWithWebhook();

        $this->rolledBack(fn () => $order->transitionTo(Order::STATUS_COMPLETED));

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_a_webhook_is_sent_once_the_transition_commits(): void
    {
        Http::fake();
        $order = $this->orderWithWebhook();

        DB::transaction(function () use ($order): void {
            $order->transitionTo(Order::STATUS_COMPLETED);
            Http::assertNothingSent();
        });

        Http::assertSentCount(1);
    }

    public function test_a_rolled_back_restock_emails_nobody(): void
    {
        Notification::fake();
        [$product, $waiting] = $this->soldOutWithSubscriber();

        $this->rolledBack(fn () => app(Inventory::class)->adjust($product, 5, 'restock'));

        Notification::assertNothingSent();
        $this->assertFalse((bool) $waiting->fresh()->notified);
    }

    public function test_a_committed_restock_emails_the_subscriber_once(): void
    {
        Notification::fake();
        [$product, $waiting] = $this->soldOutWithSubscriber();

        DB::transaction(function () use ($product): void {
            app(Inventory::class)->adjust($product, 5, 'restock');
            Notification::assertNothingSent();
        });

        Notification::assertSentOnDemandTimes(ProductBackInStockNotification::class, 1);
        $this->assertTrue((bool) $waiting->fresh()->notified);
    }

    private function rolledBack(callable $work): void
    {
        try {
            DB::transaction(function () use ($work): void {
                $work();

                throw new RuntimeException('roll back');
            });
        } catch (RuntimeException) {
        }
    }

    private function orderWithWebhook(): Order
    {
        WebhookEndpoint::create([
            'url' => 'https://erp.example.com/hook',
            'secret' => 'whsec_test',
            'events' => ['order.completed'],
            'is_active' => true,
        ]);

        return Order::create([
            'customer_email' => 'buyer@example.com',
            'total_amount' => 25,
            'status' => Order::STATUS_PAID,
            'order_date' => now()->toDateString(),
        ]);
    }

    /** @return array{Product, StockNotification} */
    private function soldOutWithSubscriber(): array
    {
        $product = Product::factory()->create(['track_inventory' => true, 'inventory_count' => 0]);

        return [$product, StockNotification::create([
            'product_id' => $product->id,
            'email' => 'want@example.com',
            'notification_type' => 'back_in_stock',
            'notified' => false,
        ])];
    }
}
