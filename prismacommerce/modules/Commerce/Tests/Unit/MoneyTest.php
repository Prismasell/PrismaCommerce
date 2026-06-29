<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Enums\RoundingMode;
use Modules\Commerce\Exceptions\CurrencyMismatchException;
use Modules\Commerce\Support\Money;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_normalizes_and_validates_currency(): void
    {
        $this->assertSame('USD', Money::of(100, 'usd')->currency);
        $this->assertSame(0, Money::zero('EUR')->minorUnits);

        $this->expectException(\InvalidArgumentException::class);
        Money::of(100, 'US');
    }

    public function test_addition_and_subtraction_use_minor_units(): void
    {
        $sum = Money::of(150, 'USD')->add(Money::of(250, 'USD'));
        $diff = Money::of(500, 'USD')->subtract(Money::of(150, 'USD'));

        $this->assertSame(400, $sum->minorUnits);
        $this->assertSame(350, $diff->minorUnits);
    }

    public function test_multiplication_rounds_according_to_mode(): void
    {
        // 1250 * 0.5 = 625 (exact)
        $this->assertSame(625, Money::of(1250, 'USD')->multiply(0.5)->minorUnits);

        // 100 * 0.125 = 12.5 -> rounding sensitive
        $this->assertSame(13, Money::of(100, 'USD')->multiply(0.125, RoundingMode::HalfUp)->minorUnits);
        $this->assertSame(12, Money::of(100, 'USD')->multiply(0.125, RoundingMode::HalfDown)->minorUnits);
        $this->assertSame(12, Money::of(100, 'USD')->multiply(0.125, RoundingMode::HalfEven)->minorUnits);
    }

    public function test_operations_across_currencies_are_rejected(): void
    {
        $this->expectException(CurrencyMismatchException::class);
        Money::of(100, 'USD')->add(Money::of(100, 'EUR'));
    }

    public function test_comparison_and_sign_helpers(): void
    {
        $ten = Money::of(1000, 'USD');
        $five = Money::of(500, 'USD');

        $this->assertTrue($ten->greaterThan($five));
        $this->assertTrue($five->lessThan($ten));
        $this->assertTrue(Money::zero('USD')->isZero());
        $this->assertTrue($ten->isPositive());
        $this->assertTrue(Money::of(-1, 'USD')->isNegative());
        $this->assertTrue($ten->equals(Money::of(1000, 'USD')));
        $this->assertFalse($ten->equals(Money::of(1000, 'EUR')));
    }
}
