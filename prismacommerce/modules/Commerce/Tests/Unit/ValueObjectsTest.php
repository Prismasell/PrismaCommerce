<?php

namespace Modules\Commerce\Tests\Unit;

use InvalidArgumentException;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Dimensions;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\OrderNumber;
use Modules\Commerce\Support\Sku;
use Modules\Commerce\Support\TaxAmount;
use Modules\Commerce\Support\Weight;
use Tests\TestCase;

class ValueObjectsTest extends TestCase
{
    public function test_address_validates_and_round_trips(): void
    {
        $address = Address::fromArray([
            'line1' => '1 Market St',
            'city' => 'Lahore',
            'country_code' => 'pk',
            'postal_code' => '54000',
        ]);

        $this->assertSame('PK', $address->countryCode);
        $this->assertSame('1 Market St', $address->toArray()['line1']);

        $this->expectException(InvalidArgumentException::class);
        new Address('', 'City', 'PK');
    }

    public function test_sku_normalizes_and_validates(): void
    {
        $this->assertSame('ABC-1', (new Sku('abc-1'))->value);
        $this->assertTrue((new Sku('x1'))->equals(new Sku('X1')));

        $this->expectException(InvalidArgumentException::class);
        new Sku('bad sku!');
    }

    public function test_order_number_format_and_builder(): void
    {
        $this->assertSame('PC-10001', OrderNumber::make('pc', 10001)->value);

        $this->expectException(InvalidArgumentException::class);
        new OrderNumber('invalid');
    }

    public function test_weight_and_dimensions(): void
    {
        $this->assertSame('kg', (new Weight(2.5, 'kg'))->unit);
        $this->assertSame(3.0, (new Dimensions(1, 2, 3))->height);

        $this->expectException(InvalidArgumentException::class);
        new Weight(-1, 'kg');
    }

    public function test_tax_amount_requires_matching_currencies(): void
    {
        $tax = new TaxAmount(Money::of(170, 'USD'), Money::of(1000, 'USD'), 0.17);

        $this->assertSame(170, $tax->amount->minorUnits);
        $this->assertSame(0.17, $tax->toArray()['rate']);

        $this->expectException(InvalidArgumentException::class);
        new TaxAmount(Money::of(170, 'USD'), Money::of(1000, 'EUR'), 0.17);
    }
}
