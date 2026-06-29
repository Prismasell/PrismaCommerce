<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Services\ExtensionRegistry;
use Tests\TestCase;

class ExtensionRegistryTest extends TestCase
{
    public function test_it_registers_and_retrieves_handlers_per_point(): void
    {
        $registry = new ExtensionRegistry;
        $registry->register('pricing.modifiers', 'HandlerA');
        $registry->register('pricing.modifiers', 'HandlerB');

        $this->assertTrue($registry->has('pricing.modifiers'));
        $this->assertFalse($registry->has('tax.calculators'));
        $this->assertSame(['HandlerA', 'HandlerB'], $registry->for('pricing.modifiers'));
        $this->assertSame([], $registry->for('tax.calculators'));
        $this->assertArrayHasKey('pricing.modifiers', $registry->all());
    }

    public function test_it_is_bound_as_a_singleton_in_the_container(): void
    {
        $this->assertInstanceOf(ExtensionRegistry::class, app(ExtensionRegistryContract::class));
        $this->assertSame(app(ExtensionRegistryContract::class), app(ExtensionRegistryContract::class));
    }
}
