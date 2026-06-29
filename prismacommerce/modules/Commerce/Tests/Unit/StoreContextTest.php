<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Commerce\Services\DefaultStoreContext;
use Tests\TestCase;

class StoreContextTest extends TestCase
{
    public function test_default_store_context_is_a_config_backed_placeholder(): void
    {
        config()->set('prisma-commerce.default_currency', 'EUR');
        config()->set('app.locale', 'fr');

        $context = app(StoreContextContract::class);

        $this->assertInstanceOf(DefaultStoreContext::class, $context);
        $this->assertNull($context->storeId());
        $this->assertSame('EUR', $context->currency());
        $this->assertSame('fr', $context->locale());
    }
}
