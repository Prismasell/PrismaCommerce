<?php

namespace Modules\Store\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Store\Database\Seeders\DefaultStoreSeeder;
use Modules\Store\Models\Store;
use Tests\TestCase;

class StoreModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_stores_table_has_standard_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('stores', [
            'public_id', 'name', 'slug', 'currency', 'locale', 'timezone', 'is_default', 'is_active',
        ]));
    }

    public function test_store_gets_a_prefixed_public_id_and_scopes(): void
    {
        $store = Store::query()->create([
            'name' => 'Shop', 'slug' => 'shop', 'is_default' => true,
        ]);

        $this->assertStringStartsWith('store_', $store->public_id);
        $this->assertTrue(Store::query()->default()->active()->whereKey($store->getKey())->exists());
    }

    public function test_default_store_seeder_is_idempotent(): void
    {
        $this->seed(DefaultStoreSeeder::class);
        $this->seed(DefaultStoreSeeder::class);

        $this->assertSame(1, Store::query()->default()->count());
        $this->assertSame('default', Store::query()->default()->first()->slug);
    }
}
