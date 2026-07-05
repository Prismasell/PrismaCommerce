<?php

namespace Modules\Cart\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Cart\Exceptions\CartNotFoundException;
use Modules\Cart\Exceptions\VariantNotPurchasableException;
use Modules\Cart\Services\CartService;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Services\InventoryService;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Tax\Models\TaxRate;
use Modules\Tax\Models\TaxZone;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    private CartService $cart;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cart = app(CartService::class);
    }

    public function test_it_is_bound_as_the_kernel_cart_contract(): void
    {
        $this->assertInstanceOf(CartService::class, app(CartContract::class));
    }

    public function test_create_returns_a_public_id_and_defaults_currency(): void
    {
        $cartId = $this->cart->create();

        $this->assertStringStartsWith('cart_', $cartId);
        $this->assertSame(3, strlen($this->cart->find($cartId)['currency']));
        $this->assertNull($this->cart->find($cartId)['customer_id']);
    }

    public function test_add_item_validates_the_variant_and_merges_on_readd(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        $cartId = $this->cart->create(currency: 'USD');

        $this->cart->addItem($cartId, $variant->public_id, 2);
        $this->cart->addItem($cartId, 'tee-red', 3); // same variant via SKU -> merges

        $items = $this->cart->find($cartId)['items'];
        $this->assertCount(1, $items);
        $this->assertSame(5, $items[0]['quantity']);
    }

    public function test_add_item_rejects_an_unknown_variant(): void
    {
        $cartId = $this->cart->create(currency: 'USD');

        $this->expectException(VariantNotPurchasableException::class);
        $this->cart->addItem($cartId, 'var_missing', 1);
    }

    public function test_update_item_sets_quantity_and_zero_removes(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        $cartId = $this->cart->create(currency: 'USD');
        $this->cart->addItem($cartId, $variant->public_id, 2);
        $itemId = $this->cart->find($cartId)['items'][0]['id'];

        $this->cart->updateItem($cartId, $itemId, 4);
        $this->assertSame(4, $this->cart->find($cartId)['items'][0]['quantity']);

        $this->cart->updateItem($cartId, $itemId, 0);
        $this->assertCount(0, $this->cart->find($cartId)['items']);
    }

    public function test_remove_item_and_expire(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        $cartId = $this->cart->create(currency: 'USD');
        $this->cart->addItem($cartId, $variant->public_id, 1);
        $itemId = $this->cart->find($cartId)['items'][0]['id'];

        $this->cart->removeItem($cartId, $itemId);
        $this->assertCount(0, $this->cart->find($cartId)['items']);

        $this->cart->expire($cartId);
        $this->assertSame('expired', $this->cart->find($cartId)['status']);

        // Expired carts are no longer mutable.
        $this->expectException(CartNotFoundException::class);
        $this->cart->addItem($cartId, $variant->public_id, 1);
    }

    public function test_missing_cart_throws(): void
    {
        $this->expectException(CartNotFoundException::class);
        $this->cart->price('cart_missing');
    }

    public function test_price_snapshot_totals_pricing_and_availability(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        app(InventoryService::class)->receive(new Sku('tee-red'), 10);

        $cartId = $this->cart->create(currency: 'USD');
        $this->cart->addItem($cartId, $variant->public_id, 2);

        $snapshot = $this->cart->price($cartId);

        $this->assertSame(2599, $snapshot['lines'][0]['unit_price_minor']);
        $this->assertSame(5198, $snapshot['lines'][0]['line_subtotal_minor']);
        $this->assertTrue($snapshot['lines'][0]['available']);
        $this->assertSame(5198, $snapshot['totals']['subtotal_minor']);
        $this->assertSame(0, $snapshot['totals']['tax_minor']); // no tax destination configured
        $this->assertSame(5198, $snapshot['totals']['grand_total_minor']);
    }

    public function test_price_snapshot_applies_tax_when_a_destination_and_zone_exist(): void
    {
        $variant = $this->makeVariant('tee-red', 1000);

        $zone = TaxZone::query()->create(['name' => 'US', 'country_code' => 'US']);
        TaxRate::query()->create([
            'tax_zone_id' => $zone->id,
            'tax_class' => 'standard',
            'name' => 'Sales Tax',
            'rate' => 0.10,
        ]);
        config()->set('prisma-commerce.tax_destination', [
            'line1' => '1 Main St',
            'city' => 'NYC',
            'country_code' => 'US',
        ]);

        $cartId = $this->cart->create(currency: 'USD');
        $this->cart->addItem($cartId, $variant->public_id, 3);

        $snapshot = $this->cart->price($cartId);

        $this->assertSame(3000, $snapshot['totals']['subtotal_minor']);
        $this->assertSame(300, $snapshot['totals']['tax_minor']);
        $this->assertSame(3300, $snapshot['totals']['grand_total_minor']);
    }

    private function makeVariant(string $sku, int $amountMinor): ProductVariant
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee-'.$sku, 'status' => 'active']);
        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => $sku]);

        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => $amountMinor,
        ]);

        return $variant;
    }
}
