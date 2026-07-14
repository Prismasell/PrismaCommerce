<?php

namespace Modules\Checkout\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Services\InventoryService;
use Modules\Order\Models\Order;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_validate_endpoint_reports_readiness(): void
    {
        $cartId = $this->cartWith(2);

        $this->postJson("/api/v1/store/carts/{$cartId}/checkout/validate")
            ->assertSuccessful()
            ->assertJsonPath('data.valid', true);
    }

    public function test_place_endpoint_creates_an_order(): void
    {
        $cartId = $this->cartWith(2);

        $orderId = $this->postJson("/api/v1/store/carts/{$cartId}/checkout", [
            'shipping_address' => ['line1' => '1 Main St', 'city' => 'NYC', 'country_code' => 'US'],
        ], ['Idempotency-Key' => 'order-key-1'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->json('data.id');

        $this->assertStringStartsWith('ord_', $orderId);
        $this->assertSame(1, Order::query()->count());
    }

    public function test_place_endpoint_is_idempotent(): void
    {
        $cartId = $this->cartWith(1);
        $headers = ['Idempotency-Key' => 'order-key-2'];
        $body = ['shipping_address' => ['line1' => '1 Main St', 'city' => 'NYC', 'country_code' => 'US']];

        $first = $this->postJson("/api/v1/store/carts/{$cartId}/checkout", $body, $headers)->json('data.id');
        $second = $this->postJson("/api/v1/store/carts/{$cartId}/checkout", $body, $headers)->json('data.id');

        $this->assertSame($first, $second);
        $this->assertSame(1, Order::query()->count());
    }

    private function cartWith(int $quantity): string
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee', 'status' => 'active']);
        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => 'tee-red']);
        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => 1500,
        ]);
        app(InventoryService::class)->receive(new Sku('tee-red'), 20);

        $carts = app(CartContract::class);
        $cartId = $carts->create(currency: 'USD');
        $carts->addItem($cartId, $variant->public_id, $quantity);

        return $cartId;
    }
}
