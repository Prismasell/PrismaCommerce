<?php

namespace Modules\Cart\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_add_and_price_a_cart_over_the_api(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);

        $cartId = $this->postJson('/api/v1/store/carts', ['currency' => 'USD'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->json('data.id');

        $this->assertStringStartsWith('cart_', $cartId);

        $this->postJson("/api/v1/store/carts/{$cartId}/items", [
            'variant_id' => $variant->public_id,
            'quantity' => 2,
        ])->assertSuccessful()->assertJsonPath('data.totals.subtotal_minor', 5198);

        $this->getJson("/api/v1/store/carts/{$cartId}/price")
            ->assertSuccessful()
            ->assertJsonPath('data.totals.grand_total_minor', 5198);
    }

    public function test_unknown_cart_and_variant_return_envelope_errors(): void
    {
        $this->getJson('/api/v1/store/carts/cart_missing')
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $cartId = $this->postJson('/api/v1/store/carts', ['currency' => 'USD'])->json('data.id');

        $this->postJson("/api/v1/store/carts/{$cartId}/items", [
            'variant_id' => 'var_missing',
            'quantity' => 1,
        ])->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_add_item_is_idempotent_with_a_key(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        $cartId = $this->postJson('/api/v1/store/carts', ['currency' => 'USD'])->json('data.id');

        $headers = ['Idempotency-Key' => 'add-once'];
        $payload = ['variant_id' => $variant->public_id, 'quantity' => 2];

        $this->postJson("/api/v1/store/carts/{$cartId}/items", $payload, $headers)->assertSuccessful();
        $this->postJson("/api/v1/store/carts/{$cartId}/items", $payload, $headers)->assertSuccessful();

        // Replayed, not applied twice: quantity is still 2.
        $this->getJson("/api/v1/store/carts/{$cartId}/price")
            ->assertJsonPath('data.lines.0.quantity', 2);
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
