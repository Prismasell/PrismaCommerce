<?php

namespace Modules\Product\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Product\Models\Product;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_returns_only_active_products_in_the_envelope(): void
    {
        Product::query()->create(['name' => 'Live', 'slug' => 'live', 'status' => 'active']);
        Product::query()->create(['name' => 'Hidden', 'slug' => 'hidden', 'status' => 'draft']);

        $response = $this->getJson('/api/v1/store/products');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.version', 'v1')
            ->assertJsonCount(1, 'data');

        $this->assertStringStartsWith('prod_', $response->json('data.0.id'));
    }

    public function test_show_returns_active_product_by_slug(): void
    {
        Product::query()->create(['name' => 'Live', 'slug' => 'live', 'status' => 'active']);

        $this->getJson('/api/v1/store/products/live')
            ->assertOk()
            ->assertJsonPath('data.slug', 'live');
    }

    public function test_show_returns_404_for_unknown_or_inactive_product(): void
    {
        Product::query()->create(['name' => 'Hidden', 'slug' => 'hidden', 'status' => 'draft']);

        $this->getJson('/api/v1/store/products/hidden')->assertNotFound()->assertJsonPath('success', false);
        $this->getJson('/api/v1/store/products/missing')->assertNotFound();
    }
}
