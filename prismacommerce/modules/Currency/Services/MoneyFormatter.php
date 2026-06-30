<?php

namespace Modules\Currency\Services;

use Modules\Commerce\Support\Money;
use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Contracts\MoneyFormatterContract;

/**
 * Deterministic money formatter: converts minor units to major using the
 * currency's digits and prefixes the symbol (e.g. $19.99, ¥1,999, -$5.00).
 * Locale-aware ICU formatting can be layered on later via the same contract.
 */
class MoneyFormatter implements MoneyFormatterContract
{
    public function __construct(
        private readonly CurrencyRegistryContract $registry,
    ) {}

    public function format(Money $money, ?string $locale = null): string
    {
        $currency = $this->registry->get($money->currency);
        $digits = $currency?->minorUnitDigits ?? 2;
        $symbol = $currency?->symbol ?? ($money->currency.' ');

        $negative = $money->minorUnits < 0;
        $major = abs($money->minorUnits) / (10 ** $digits);

        return ($negative ? '-' : '').$symbol.number_format($major, $digits);
    }
}
