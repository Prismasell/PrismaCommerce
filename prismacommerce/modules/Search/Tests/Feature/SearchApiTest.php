<?php

namespace Modules\Search\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Search\Services\CatalogIndexer;
use Tests\TestCase;

class SearchApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_endpoint_returns_projected_hits(): void
    {
        $this->makeProduct('Red Running Shoes', 'red-running-shoes');
        $this->makeProduct('Blue Wool Hat', 'blue-wool-hat');
        app(CatalogIndexer::class)->reindex();

        $response = $this->getJson('/api/v1/store/search?q=running')
            ->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.count', 1);

        $hit = $response->json('data.0');
        $this->assertSame('red-running-shoes', $hit['slug']);
        // Storefront-safe: no internal fields leak.
        $this->assertArrayNotHasKey('store_id', $hit);
        $this->assertArrayNotHasKey('status', $hit);
    }

    public function test_search_endpoint_returns_empty_for_no_match(): void
    {
        $this->makeProduct('Red Running Shoes', 'red-running-shoes');
        app(CatalogIndexer::class)->reindex();

        $this->getJson('/api/v1/store/search?q=umbrella')
            ->assertSuccessful()
            ->assertJsonPath('meta.count', 0)
            ->assertJsonPath('data', []);
    }

    private function makeProduct(string $name, string $slug): Product
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => $name, 'slug' => $slug, 'status' => 'active']);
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
