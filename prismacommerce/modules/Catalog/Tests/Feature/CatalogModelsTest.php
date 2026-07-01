<?php

namespace Modules\Catalog\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Modules\Product\Models\Product;
use Tests\TestCase;

class CatalogModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_tables_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('categories', ['public_id', 'parent_id', 'slug', 'position', 'is_active']));
        $this->assertTrue(Schema::hasColumns('brands', ['public_id', 'slug', 'is_active']));
        $this->assertTrue(Schema::hasColumns('category_product', ['category_id', 'product_id']));
        $this->assertTrue(Schema::hasColumns('brand_product', ['brand_id', 'product_id']));
    }

    public function test_category_tree_relations(): void
    {
        $parent = Category::query()->create(['name' => 'Root', 'slug' => 'root']);
        $child = Category::query()->create(['name' => 'Child', 'slug' => 'child', 'parent_id' => $parent->id]);

        $this->assertStringStartsWith('cat_', $parent->public_id);
        $this->assertSame($parent->id, $child->parent->id);
        $this->assertTrue($parent->children->contains($child));
        $this->assertSame(1, Category::query()->roots()->count());
    }

    public function test_product_assignment_to_categories_and_one_brand(): void
    {
        $product = Product::query()->create(['name' => 'Gadget', 'slug' => 'gadget', 'status' => 'active']);
        $category = Category::query()->create(['name' => 'Tech', 'slug' => 'tech']);
        $brand = Brand::query()->create(['name' => 'Acme', 'slug' => 'acme']);

        $category->products()->attach($product);
        $brand->products()->attach($product);

        $this->assertTrue($category->products->contains($product));
        $this->assertTrue($brand->products->contains($product));
    }
}
