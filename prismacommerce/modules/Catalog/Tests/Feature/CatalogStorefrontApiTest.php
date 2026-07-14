<?php

namespace Modules\Catalog\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Tests\TestCase;

class CatalogStorefrontApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_endpoint_returns_active_tree(): void
    {
        $parent = Category::query()->create(['name' => 'Apparel', 'slug' => 'apparel', 'is_active' => true]);
        Category::query()->create(['name' => 'Shirts', 'slug' => 'shirts', 'parent_id' => $parent->id, 'is_active' => true]);
        Category::query()->create(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);

        $this->getJson('/api/v1/store/categories')
            ->assertSuccessful()
            ->assertJsonPath('data.0.slug', 'apparel')
            ->assertJsonPath('data.0.children.0.slug', 'shirts')
            ->assertJsonMissing(['slug' => 'hidden']);
    }

    public function test_category_by_slug_finds_nested_node_and_404s_unknown(): void
    {
        $parent = Category::query()->create(['name' => 'Apparel', 'slug' => 'apparel', 'is_active' => true]);
        Category::query()->create(['name' => 'Shirts', 'slug' => 'shirts', 'parent_id' => $parent->id, 'is_active' => true]);

        $this->getJson('/api/v1/store/categories/shirts')
            ->assertSuccessful()
            ->assertJsonPath('data.slug', 'shirts');

        $this->getJson('/api/v1/store/categories/missing')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_brands_endpoints(): void
    {
        Brand::query()->create(['name' => 'Acme', 'slug' => 'acme', 'is_active' => true]);

        $this->getJson('/api/v1/store/brands')
            ->assertSuccessful()
            ->assertJsonPath('data.0.slug', 'acme');

        $this->getJson('/api/v1/store/brands/acme')
            ->assertSuccessful()
            ->assertJsonPath('data.slug', 'acme');

        $this->getJson('/api/v1/store/brands/nope')->assertNotFound();
    }
}
