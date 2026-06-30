<?php

namespace Modules\Currency\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Currency\Services\StoreCurrency;
use Modules\Store\Database\Seeders\DefaultStoreSeeder;
use Modules\Store\Models\Store;
use Tests\TestCase;

class StoreCurrencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_resolves_the_active_store_currency(): void
    {
        $this->seed(DefaultStoreSeeder::class);

        $storeCurrency = app(StoreCurrency::class);

        $this->assertSame('USD', $storeCurrency->current()->code);
        $this->assertTrue($storeCurrency->isSupported());
    }

    public function test_it_falls_back_to_default_for_an_unknown_store_currency(): void
    {
        Store::query()->create([
            'name' => 'Odd', 'slug' => 'odd', 'currency' => 'XOF', 'is_default' => true,
        ]);

        $storeCurrency = app(StoreCurrency::class);

        // XOF is not defined in the catalogue → fall back to the default (USD).
        $this->assertSame('USD', $storeCurrency->current()->code);
        $this->assertFalse($storeCurrency->isSupported());
    }
}
