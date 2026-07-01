<?php

namespace Modules\Catalog\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Services\CatalogService;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Product\Models\Product;
use Tests\TestCase;

class CatalogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_service_overrides_the_contract(): void
    {
        $this->assertInstanceOf(CatalogService::class, app(ProductCatalogContract::class));
    }

    public function test_categories_returns_an_active_tree(): void
    {
        $root = Category::query()->create(['name' => 'Root', 'slug' => 'root']);
        Category::query()->create(['name' => 'Child', 'slug' => 'child', 'parent_id' => $root->id]);
        Category::query()->create(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);

        $tree = app(ProductCatalogContract::class)->categories();

        $this->assertCount(1, $tree);
        $this->assertSame('root', $tree[0]['slug']);
        $this->assertSame('child', $tree[0]['children'][0]['slug']);
    }

    public function test_list_products_filters_by_category_and_brand(): void
    {
        $catalog = app(ProductCatalogContract::class);

        $inTech = Product::query()->create(['name' => 'Phone', 'slug' => 'phone', 'status' => 'active']);
        $other = Product::query()->create(['name' => 'Book', 'slug' => 'book', 'status' => 'active']);

        $tech = Category::query()->create(['name' => 'Tech', 'slug' => 'tech']);
        $acme = Brand::query()->create(['name' => 'Acme', 'slug' => 'acme']);
        $tech->products()->attach($inTech);
        $acme->products()->attach($inTech);

        $byCategory = $catalog->listProducts(['category' => 'tech']);
        $byBrand = $catalog->listProducts(['brand' => 'acme']);

        $this->assertSame(['phone'], array_column($byCategory, 'slug'));
        $this->assertSame(['phone'], array_column($byBrand, 'slug'));
        $this->assertCount(2, $catalog->listProducts());
    }

    public function test_brands_lists_active_brands(): void
    {
        Brand::query()->create(['name' => 'Acme', 'slug' => 'acme']);
        Brand::query()->create(['name' => 'Gone', 'slug' => 'gone', 'is_active' => false]);

        $brands = app(ProductCatalogContract::class)->brands();

        $this->assertSame(['acme'], array_column($brands, 'slug'));
    }
}
