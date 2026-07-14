<?php

namespace Modules\Variant\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class VariantStorefrontApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_variant_by_sku_or_public_id(): void
    {
        $variant = $this->makeVariant();

        $this->getJson("/api/v1/store/variants/{$variant->public_id}")
            ->assertSuccessful()
            ->assertJsonPath('data.sku', 'TEE-RED')
            ->assertJsonPath('data.price.final_minor', 2599);

        $this->getJson('/api/v1/store/variants/tee-red')
            ->assertSuccessful()
            ->assertJsonPath('data.sku', 'TEE-RED');

        $this->getJson('/api/v1/store/variants/missing')->assertNotFound();
    }

    public function test_variants_for_a_product(): void
    {
        $variant = $this->makeVariant();

        $this->getJson("/api/v1/store/products/{$variant->product->slug}/variants")
            ->assertSuccessful()
            ->assertJsonPath('data.0.sku', 'TEE-RED');

        $this->getJson('/api/v1/store/products/missing/variants')->assertNotFound();
    }

    private function makeVariant(): ProductVariant
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee', 'status' => 'active']);
        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => 'tee-red']);
        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => 2599,
        ]);

        return $variant;
    }
}
