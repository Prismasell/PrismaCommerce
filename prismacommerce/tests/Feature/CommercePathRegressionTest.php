<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Models\StockItem;
use Modules\Inventory\Services\InventoryService;
use Modules\Notification\Models\NotificationRecord;
use Modules\Order\Models\Order;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Search\Services\CatalogIndexer;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

/**
 * M1B-20 regression: the full commerce path over the storefront API —
 * catalog + search -> cart -> checkout -> order confirmation — exercising the
 * whole stack (pricing, inventory reservation/commit, tax, payment, order
 * snapshot, notifications) end to end.
 */
class CommercePathRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_headless_shopper_can_browse_search_cart_checkout_and_confirm(): void
    {
        $this->seedCatalog();

        // Catalog is browsable.
        $this->getJson('/api/v1/store/products')
            ->assertSuccessful()
            ->assertJsonPath('data.0.slug', 'running-shoes');

        // Search finds it (storefront-safe projection).
        app(CatalogIndexer::class)->reindex();
        $this->getJson('/api/v1/store/search?q=running')
            ->assertSuccessful()
            ->assertJsonPath('meta.count', 1)
            ->assertJsonPath('data.0.slug', 'running-shoes');

        // Discover the variant.
        $variantId = $this->getJson('/api/v1/store/products/running-shoes/variants')
            ->assertSuccessful()
            ->json('data.0.id');

        // Build a cart.
        $cartId = $this->postJson('/api/v1/store/carts', ['currency' => 'USD'])
            ->assertCreated()->json('data.id');

        $this->postJson("/api/v1/store/carts/{$cartId}/items", ['variant_id' => $variantId, 'quantity' => 2])
            ->assertSuccessful()
            ->assertJsonPath('data.totals.subtotal_minor', 9000);

        // Check out (idempotent).
        $orderId = $this->postJson(
            "/api/v1/store/carts/{$cartId}/checkout",
            ['shipping_address' => ['line1' => '1 Main St', 'city' => 'NYC', 'country_code' => 'US']],
            ['Idempotency-Key' => 'regression-key-1'],
        )->assertCreated()->json('data.id');

        $this->assertStringStartsWith('ord_', $orderId);

        // Confirmation is retrievable and storefront-safe. Grand total is the
        // 9000 subtotal plus the $5.00 flat-rate shipping added at checkout.
        $confirmation = $this->getJson("/api/v1/store/orders/{$orderId}")
            ->assertSuccessful()
            ->assertJsonPath('data.totals.grand_total_minor', 9500)
            ->json('data');
        $this->assertArrayNotHasKey('customer_id', $confirmation);

        // Stock was reserved then committed: 10 -> 8.
        $this->assertSame(8, StockItem::query()->where('sku', 'RUN-1')->value('on_hand'));

        // The order fired a notification.
        $this->assertTrue(NotificationRecord::query()->where('type', 'order.placed')->exists());

        // Duplicate checkout with the same key returns the same order (no dup / no re-charge).
        $again = $this->postJson(
            "/api/v1/store/carts/{$cartId}/checkout",
            ['shipping_address' => ['line1' => '1 Main St', 'city' => 'NYC', 'country_code' => 'US']],
            ['Idempotency-Key' => 'regression-key-1'],
        )->json('data.id');
        $this->assertSame($orderId, $again);
        $this->assertSame(1, Order::query()->count());
    }

    private function seedCatalog(): void
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Running Shoes', 'slug' => 'running-shoes', 'status' => 'active']);
        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => 'run-1']);
        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => 4500,
        ]);
        app(InventoryService::class)->receive(new Sku('run-1'), 10);
    }
}
