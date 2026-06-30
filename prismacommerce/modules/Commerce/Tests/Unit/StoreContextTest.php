<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Services\DefaultStoreContext;
use Tests\TestCase;

class StoreContextTest extends TestCase
{
    public function test_default_store_context_is_a_config_backed_placeholder(): void
    {
        // The kernel placeholder is the safe fallback. Once the Store module is
        // present it binds a database-backed context, so this asserts the
        // placeholder's own behaviour directly.
        config()->set('prisma-commerce.default_currency', 'EUR');
        config()->set('app.locale', 'fr');

        $context = new DefaultStoreContext;

        $this->assertNull($context->storeId());
        $this->assertSame('EUR', $context->currency());
        $this->assertSame('fr', $context->locale());
    }
}
