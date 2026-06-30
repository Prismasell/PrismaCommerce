<?php

namespace Modules\Store\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Store\Database\Seeders\DefaultStoreSeeder;
use Modules\Store\Services\StoreContext;
use Tests\TestCase;

class StoreContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_context_is_database_backed(): void
    {
        $this->assertInstanceOf(StoreContext::class, app(StoreContextContract::class));
    }

    public function test_it_resolves_the_default_store(): void
    {
        config()->set('prisma-commerce.default_currency', 'PKR');
        $this->seed(DefaultStoreSeeder::class);

        $context = app(StoreContextContract::class);

        $this->assertStringStartsWith('store_', (string) $context->storeId());
        $this->assertSame('PKR', $context->currency());
        $this->assertSame('en', $context->locale());
    }

    public function test_it_falls_back_to_config_when_no_store_exists(): void
    {
        config()->set('prisma-commerce.default_currency', 'EUR');

        $context = app(StoreContextContract::class);

        $this->assertNull($context->storeId());
        $this->assertSame('EUR', $context->currency());
    }
}
