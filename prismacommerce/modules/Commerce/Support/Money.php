<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;
use Modules\Commerce\Enums\RoundingMode;
use Modules\Commerce\Exceptions\CurrencyMismatchException;

/**
 * Immutable money value object. Amounts are stored as integer minor units (e.g.
 * cents) to avoid floating-point drift; the currency is an ISO 4217 alpha code.
 * Full currency metadata (minor-unit digits, formatting) arrives with the
 * Currency Foundation (M1B-05); the kernel only needs safe arithmetic.
 */
final readonly class Money
{
    public int $minorUnits;

    public string $currency;

    public function __construct(int $minorUnits, string $currency)
    {
        $currency = strtoupper($currency);

        if (! preg_match('/^[A-Z]{3}$/', $currency)) {
            throw new InvalidArgumentException("Invalid ISO 4217 currency code [{$currency}].");
        }

        $this->minorUnits = $minorUnits;
        $this->currency = $currency;
    }

    public static function of(int $minorUnits, string $currency): self
    {
        return new self($minorUnits, $currency);
    }

    public static function zero(string $currency): self
    {
        return new self(0, $currency);
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->minorUnits + $other->minorUnits, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self($this->minorUnits - $other->minorUnits, $this->currency);
    }

    public function multiply(float $factor, RoundingMode $rounding = RoundingMode::HalfUp): self
    {
        $result = (int) round($this->minorUnits * $factor, 0, $rounding->phpMode());

        return new self($result, $this->currency);
    }

    public function isZero(): bool
    {
        return $this->minorUnits === 0;
    }

    public function isPositive(): bool
    {
        return $this->minorUnits > 0;
    }

    public function isNegative(): bool
    {
        return $this->minorUnits < 0;
    }

    public function equals(self $other): bool
    {
        return $this->currency === $other->currency && $this->minorUnits === $other->minorUnits;
    }

    public function compareTo(self $other): int
    {
        $this->assertSameCurrency($other);

        return $this->minorUnits <=> $other->minorUnits;
    }

    public function greaterThan(self $other): bool
    {
        return $this->compareTo($other) > 0;
    }

    public function lessThan(self $other): bool
    {
        return $this->compareTo($other) < 0;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw CurrencyMismatchException::between($this->currency, $other->currency);
        }
    }
}
