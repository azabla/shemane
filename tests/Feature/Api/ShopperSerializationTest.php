<?php

namespace Tests\Feature\Api;

use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\ProductReview;
use App\Models\ReturnRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ShopperSerializationTest extends TestCase
{
    use RefreshDatabase;

    private const PRODUCT_INTERNALS = [
        'supplier_id', 'supplier_product_id', 'supplier_variant_id', 'downloadable_file',
        'low_stock_threshold', 'list_on_facebook', 'team_id', 'store_id', 'deleted_at',
    ];

    private const ORDER_INTERNALS = [
        'transaction_id', 'supplier_id', 'supplier_order_reference', 'supplier_response',
        'is_dropshipped', 'team_id', 'store_id', 'customer_id', 'changed_by', 'notes',
    ];

    private User $shopper;

    protected function setUp(): void
    {
        parent::setUp();
        $this->shopper = User::factory()->create();
        Sanctum::actingAs($this->shopper);
    }

    public function test_product_endpoints_hide_internals_from_shoppers(): void
    {
        $product = $this->productWithInternals();

        foreach (['/api/products', "/api/products/{$product->id}", "/api/products/{$product->slug}"] as $url) {
            $response = $this->getJson($url)->assertOk();

            $this->assertStringContainsString($product->name, $response->getContent());
            $this->assertKeysAbsent(self::PRODUCT_INTERNALS, $response->json(), $url);
        }
    }

    public function test_product_endpoint_shows_shoppers_only_approved_reviews_without_the_author(): void
    {
        $product = $this->productWithInternals();
        $this->review($product, 'Lovely weave', true);
        $this->review($product, 'Awaiting moderation', false);

        $response = $this->getJson("/api/products/{$product->id}")->assertOk();

        $this->assertSame(['Lovely weave'], array_column($response->json('data.review'), 'comments'));
        $this->assertKeysAbsent(['customer_id'], $response->json(), 'product reviews');
    }

    public function test_collections_show_shoppers_only_listed_products(): void
    {
        $collection = ProductCollection::factory()->create(['slug' => 'highland-weaves']);
        $listed = $this->productWithInternals();
        $draft = Product::factory()->create(['name' => 'Unreleased Gabi', 'status' => 'draft']);
        $collection->products()->attach([$listed->id => ['quantity' => 2], $draft->id => ['quantity' => 1]]);

        foreach (['/api/collections' => '0.products', '/api/collections?per_page=5' => 'data.0.products', "/api/collections/{$collection->id}" => 'data.products', "/api/collections/{$collection->slug}" => 'data.products'] as $url => $path) {
            $response = $this->getJson($url)->assertOk();

            $this->assertSame([$listed->id], array_column($response->json($path), 'id'), $url);
            $this->assertSame(2, $response->json($path.'.0.pivot.quantity'));
            $this->assertKeysAbsent(self::PRODUCT_INTERNALS, $response->json(), $url);
        }
    }

    public function test_cart_endpoints_hide_internals(): void
    {
        $product = $this->productWithInternals();

        $created = $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 1])->assertCreated();
        $line = CartItem::firstOrFail();
        $updated = $this->putJson("/api/cart/{$line->id}", ['quantity' => 2])->assertOk();
        $listed = $this->getJson('/api/cart')->assertOk();

        $this->assertSame($product->id, $listed->json('data.0.product.id'));
        foreach ([$created, $updated, $listed] as $response) {
            $this->assertKeysAbsent([...self::PRODUCT_INTERNALS, 'guest_token', 'configuration_key'], $response->json(), 'cart');
        }
    }

    public function test_order_endpoints_hide_internals_from_the_buyer(): void
    {
        $order = $this->orderWithInternals();

        foreach (['/api/orders', "/api/orders/{$order->id}"] as $url) {
            $this->assertKeysAbsent(self::ORDER_INTERNALS, $this->getJson($url)->assertOk()->json(), $url);
        }

        $this->getJson("/api/orders/{$order->id}")
            ->assertJsonPath('data.supplier_tracking_number', 'TRACK-1')
            ->assertJsonPath('data.status_history.0.to_status', Order::STATUS_COMPLETED);
    }

    public function test_return_endpoints_hide_internals_from_the_buyer(): void
    {
        $return = $this->returnFor($this->orderWithInternals());

        foreach (['/api/returns', "/api/returns/{$return->id}"] as $url) {
            $body = $this->getJson($url)->assertOk()->json();
            $order = $body['order'] ?? $body['data'][0]['order'];

            $this->assertSame($return->order_id, $order['id']);
            $this->assertKeysAbsent(self::ORDER_INTERNALS, $order, $url);
            $this->assertKeysAbsent(['approved_by', 'notes'], $body, $url);
        }
    }

    public function test_the_customer_profile_hides_the_tenant(): void
    {
        $this->assertKeysAbsent(['team_id', 'store_id'], $this->getJson('/api/customer')->assertOk()->json(), 'show');
        $this->assertKeysAbsent(['team_id', 'store_id'], $this->putJson('/api/customer', ['city' => 'Lalibela'])->assertOk()->json(), 'update');
    }

    public function test_staff_still_receive_the_full_records(): void
    {
        $product = $this->productWithInternals();
        $return = $this->returnFor($this->orderWithInternals());
        Role::findOrCreate('super_admin', 'web');
        Sanctum::actingAs(User::factory()->create()->assignRole('super_admin'));

        $this->getJson("/api/products/{$product->id}")->assertOk()->assertJsonPath('data.downloadable_file', 'private/pattern.pdf');
        $this->getJson("/api/returns/{$return->id}")->assertOk()->assertJsonPath('order.transaction_id', 'ch_secret');
    }

    private function productWithInternals(): Product
    {
        $product = Product::factory()->create([
            'supplier_product_id' => 'SUP-9',
            'downloadable_file' => 'private/pattern.pdf',
            'low_stock_threshold' => 3,
            'track_inventory' => true,
            'inventory_count' => 10,
        ]);

        return $product->fresh();
    }

    private function review(Product $product, string $comments, bool $approved): void
    {
        ProductReview::factory()->create([
            'product_id' => $product->id,
            'customer_id' => Customer::factory()->create()->id,
            'comments' => $comments,
        ])->forceFill(['approved' => $approved])->save();
    }

    private function orderWithInternals(): Order
    {
        $order = Order::create([
            'user_id' => $this->shopper->id,
            'customer_email' => $this->shopper->email,
            'total_amount' => 25,
            'status' => Order::STATUS_PAID,
            'order_date' => now()->toDateString(),
            'transaction_id' => 'ch_secret',
            'supplier_response' => ['cost' => 4],
            'supplier_tracking_number' => 'TRACK-1',
        ]);
        $order->items()->create(['product_name' => 'Netela', 'product_id' => Product::factory()->create()->id, 'quantity' => 1, 'price' => 25]);
        $order->transitionTo(Order::STATUS_COMPLETED, $this->shopper->id, 'internal remark');

        return $order;
    }

    private function returnFor(Order $order): ReturnRequest
    {
        $return = ReturnRequest::create([
            'order_id' => $order->id,
            'customer_id' => $this->shopper->id,
            'reason' => 'Wrong size',
            'status' => 'pending',
        ]);
        $return->items()->create(['order_item_id' => $order->items()->first()->id, 'quantity' => 1, 'notes' => 'internal remark']);

        return $return;
    }

    /** @param  list<string>  $keys */
    private function assertKeysAbsent(array $keys, array $payload, string $context): void
    {
        $found = [];
        $walk = function (array $node) use (&$walk, &$found): void {
            foreach ($node as $key => $value) {
                $found[] = $key;
                is_array($value) && $walk($value);
            }
        };
        $walk($payload);

        $this->assertSame([], array_values(array_intersect($keys, array_filter($found, 'is_string'))), $context);
    }
}
