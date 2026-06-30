<?php

namespace Modules\Currency\Tests\Unit;

use Modules\Commerce\Support\Money;
use Modules\Currency\Contracts\MoneyFormatterContract;
use Tests\TestCase;

class MoneyFormatterTest extends TestCase
{
    private function formatter(): MoneyFormatterContract
    {
        return app(MoneyFormatterContract::class);
    }

    public function test_it_formats_using_currency_digits_and_symbol(): void
    {
        $this->assertSame('$19.99', $this->formatter()->format(Money::of(1999, 'USD')));
        $this->assertSame('£1,250.00', $this->formatter()->format(Money::of(125000, 'GBP')));
    }

    public function test_zero_digit_currency_has_no_decimals(): void
    {
        $this->assertSame('¥1,999', $this->formatter()->format(Money::of(1999, 'JPY')));
    }

    public function test_negative_amounts_are_signed_before_the_symbol(): void
    {
        $this->assertSame('-$5.00', $this->formatter()->format(Money::of(-500, 'USD')));
    }

    public function test_unknown_currency_falls_back_to_code(): void
    {
        $this->assertSame('XOF 1.00', $this->formatter()->format(Money::of(100, 'XOF')));
    }
}
