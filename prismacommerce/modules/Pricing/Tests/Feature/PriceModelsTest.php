<?php

namespace Modules\Pricing\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Tests\TestCase;

class PriceModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_tables_exist_with_standard_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('price_lists', ['public_id', 'store_id', 'slug', 'currency', 'is_default']));
        $this->assertTrue(Schema::hasColumns('prices', [
            'public_id', 'price_list_id', 'priceable_type', 'priceable_id',
            'amount_minor', 'compare_at_minor', 'sale_minor', 'sale_starts_at', 'sale_ends_at',
        ]));
    }

    public function test_default_price_list_seeder_is_idempotent(): void
    {
        $this->seed(DefaultPriceListSeeder::class);
        $this->seed(DefaultPriceListSeeder::class);

        $this->assertSame(1, PriceList::query()->default()->count());
        $this->assertStringStartsWith('plist_', PriceList::query()->default()->first()->public_id);
    }

    public function test_price_belongs_to_a_list_and_exposes_money(): void
    {
        $this->seed(DefaultPriceListSeeder::class);
        $list = PriceList::query()->default()->first();

        $price = Price::query()->create([
            'price_list_id' => $list->id,
            'priceable_type' => 'variant',
            'priceable_id' => 'var_123',
            'currency' => 'USD',
            'amount_minor' => 1999,
            'compare_at_minor' => 2499,
        ]);

        $this->assertStringStartsWith('price_', $price->public_id);
        $this->assertSame($list->id, $price->priceList->id);
        $this->assertSame(1999, $price->amount()->minorUnits);
        $this->assertSame(2499, $price->compareAt()->minorUnits);
        $this->assertNull($price->sale());
    }
}
