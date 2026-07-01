<?php

namespace Modules\Product\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Product\Services\ProductCatalogService;
use Tests\TestCase;

class ProductCatalogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_is_bound(): void
    {
        $this->assertInstanceOf(ProductCatalogService::class, app(ProductCatalogContract::class));
    }

    public function test_find_product_read_model_includes_price_and_media(): void
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Widget', 'slug' => 'widget', 'status' => 'active']);
        $product->media()->create(['path' => 'a.jpg', 'is_primary' => true]);

        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'product',
            'priceable_id' => $product->public_id,
            'currency' => 'USD',
            'amount_minor' => 4999,
        ]);

        $model = app(ProductCatalogContract::class)->findProduct('widget');

        $this->assertSame('widget', $model['slug']);
        $this->assertSame($product->public_id, $model['id']);
        $this->assertSame(4999, $model['price']['final_minor']);
        $this->assertCount(1, $model['media']);
    }

    public function test_list_products_filters_by_status_and_variant_catalog_placeholders(): void
    {
        Product::query()->create(['name' => 'A', 'slug' => 'a', 'status' => 'active']);
        Product::query()->create(['name' => 'B', 'slug' => 'b', 'status' => 'draft']);

        $catalog = app(ProductCatalogContract::class);

        $this->assertCount(1, $catalog->listProducts(['status' => 'active']));
        $this->assertNull($catalog->findVariant('var_x'));
        $this->assertSame([], $catalog->categories());
        $this->assertSame([], $catalog->brands());
    }
}
