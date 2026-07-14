<?php

namespace Modules\Search\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Search\Services\CatalogIndexer;
use Modules\Search\Services\StorefrontCatalogProjector;
use Tests\TestCase;

class CatalogIndexerTest extends TestCase
{
    use RefreshDatabase;

    public function test_projection_is_storefront_safe(): void
    {
        $projection = app(StorefrontCatalogProjector::class)->projectProduct([
            'id' => 'prod_1',
            'name' => 'Shoe',
            'slug' => 'shoe',
            'type' => 'simple',
            'status' => 'active',
            'description' => 'A shoe',
            'store_id' => 7,
            'price' => ['base_minor' => 5000, 'final_minor' => 4500, 'currency' => 'USD', 'on_sale' => true],
            'media' => [['path' => '/img/a.jpg', 'is_primary' => true]],
        ]);

        // Only the public whitelist is present — no store_id / internal fields.
        $this->assertSame(['id', 'name', 'slug', 'description', 'price', 'image'], array_keys($projection));
        $this->assertArrayNotHasKey('store_id', $projection);
        $this->assertSame(['final_minor' => 4500, 'currency' => 'USD', 'on_sale' => true], $projection['price']);
        $this->assertSame('/img/a.jpg', $projection['image']);
    }

    public function test_reindex_indexes_only_active_products(): void
    {
        $this->makeProduct('Active Tee', 'active-tee', 'active');
        $this->makeProduct('Draft Tee', 'draft-tee', 'draft');

        $count = app(CatalogIndexer::class)->reindex();

        $this->assertSame(1, $count);
        $hits = app(SearchIndexContract::class)->search('products', 'tee');
        $this->assertCount(1, $hits);
        $this->assertSame('active-tee', $hits[0]['slug']);
    }

    public function test_reindex_is_idempotent(): void
    {
        $this->makeProduct('Active Tee', 'active-tee', 'active');

        app(CatalogIndexer::class)->reindex();
        app(CatalogIndexer::class)->reindex();

        $this->assertCount(1, app(SearchIndexContract::class)->search('products', 'tee'));
    }

    public function test_index_product_removes_it_when_no_longer_active(): void
    {
        $product = $this->makeProduct('Active Tee', 'active-tee', 'active');
        $indexer = app(CatalogIndexer::class);
        $indexer->indexProduct($product->public_id);
        $this->assertCount(1, app(SearchIndexContract::class)->search('products', 'tee'));

        $product->update(['status' => 'archived']);
        $indexer->indexProduct($product->public_id);
        $this->assertCount(0, app(SearchIndexContract::class)->search('products', 'tee'));
    }

    private function makeProduct(string $name, string $slug, string $status): Product
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => $name, 'slug' => $slug, 'status' => $status]);
        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'product',
            'priceable_id' => $product->public_id,
            'currency' => 'USD',
            'amount_minor' => 1999,
        ]);

        return $product;
    }
}
