<?php

namespace Modules\Variant\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\Attribute;
use Modules\Variant\Models\ProductVariant;
use Modules\Variant\Services\VariantCatalogService;
use Tests\TestCase;

class VariantCatalogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_is_completed_with_variant_reads(): void
    {
        $this->assertInstanceOf(VariantCatalogService::class, app(ProductCatalogContract::class));
        // Inherited catalog behaviour still works.
        $this->assertSame([], app(ProductCatalogContract::class)->categories());
    }

    private function makeVariant(): ProductVariant
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee', 'status' => 'active']);
        $color = Attribute::query()->create(['name' => 'Color', 'slug' => 'color']);
        $red = $color->options()->create(['value' => 'red', 'label' => 'Red']);

        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => 'tee-red']);
        $variant->options()->attach($red);

        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => 2599,
        ]);

        return $variant;
    }

    public function test_find_variant_by_public_id_returns_sku_options_and_price(): void
    {
        $variant = $this->makeVariant();

        $model = app(ProductCatalogContract::class)->findVariant($variant->public_id);

        $this->assertSame('TEE-RED', $model['sku']);
        $this->assertSame('color', $model['options'][0]['attribute']);
        $this->assertSame('red', $model['options'][0]['value']);
        $this->assertSame(2599, $model['price']['final_minor']);
    }

    public function test_find_variant_by_sku_and_unknown(): void
    {
        $this->makeVariant();

        $this->assertNotNull(app(ProductCatalogContract::class)->findVariant('tee-red'));
        $this->assertNull(app(ProductCatalogContract::class)->findVariant('missing'));
    }
}
