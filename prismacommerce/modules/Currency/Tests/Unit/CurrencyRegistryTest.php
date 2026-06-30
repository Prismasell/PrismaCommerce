<?php

namespace Modules\Currency\Tests\Unit;

use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Data\Currency;
use Tests\TestCase;

class CurrencyRegistryTest extends TestCase
{
    private function registry(): CurrencyRegistryContract
    {
        return app(CurrencyRegistryContract::class);
    }

    public function test_minor_unit_rules_per_currency(): void
    {
        $usd = $this->registry()->get('USD');
        $jpy = $this->registry()->get('JPY');
        $bhd = new Currency('BHD', 'Bahraini Dinar', 3, '.د.ب');

        $this->assertSame(1999, $usd->toMinor(19.99));
        $this->assertSame(19.99, $usd->toMajor(1999));
        $this->assertSame(1999, $jpy->toMinor(1999.0));   // 0 digits
        $this->assertSame(1999, $bhd->toMinor(1.999));      // 3 digits
        $this->assertSame(2500, $usd->money(25.00)->minorUnits);
    }

    public function test_registry_lookups_and_enabled_set(): void
    {
        $registry = $this->registry();

        $this->assertTrue($registry->has('usd'));
        $this->assertNull($registry->get('ZZZ'));
        $this->assertTrue($registry->isEnabled('USD'));
        $this->assertFalse($registry->isEnabled('BHD')); // defined but not enabled
        $this->assertSame('USD', $registry->default()->code);
        $this->assertArrayHasKey('USD', $registry->enabled());
    }
}
