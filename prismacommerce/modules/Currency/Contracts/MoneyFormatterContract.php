<?php

namespace Modules\Currency\Contracts;

use Modules\Commerce\Support\Money;

/**
 * Formats a Money value into a human-readable display string using the currency's
 * minor-unit digits and symbol.
 */
interface MoneyFormatterContract
{
    public function format(Money $money, ?string $locale = null): string;
}
