<?php

namespace Modules\Currency\Data;

use InvalidArgumentException;
use Modules\Commerce\Support\Money;

/**
 * An ISO 4217 currency definition with its minor-unit rules. Encapsulates the
 * conversion between major units (e.g. dollars) and the integer minor units
 * (e.g. cents) that Money stores.
 */
final readonly class Currency
{
    public function __construct(
        public string $code,
        public string $name,
        public int $minorUnitDigits,
        public string $symbol,
    ) {
        if (! preg_match('/^[A-Z]{3}$/', $code)) {
            throw new InvalidArgumentException("Invalid currency code [{$code}].");
        }

        if ($minorUnitDigits < 0) {
            throw new InvalidArgumentException('Minor unit digits cannot be negative.');
        }
    }

    public function factor(): int
    {
        return 10 ** $this->minorUnitDigits;
    }

    /**
     * Convert a major amount (e.g. 19.99) into integer minor units (e.g. 1999).
     */
    public function toMinor(float $major): int
    {
        return (int) round($major * $this->factor());
    }

    /**
     * Convert integer minor units into a major amount.
     */
    public function toMajor(int $minor): float
    {
        return $minor / $this->factor();
    }

    /**
     * Build a Money value in this currency from a major amount.
     */
    public function money(float $major): Money
    {
        return new Money($this->toMinor($major), $this->code);
    }
}
