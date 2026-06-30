<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;
use Stringable;

/**
 * Stock Keeping Unit value object. Normalized to uppercase; allows letters,
 * numbers, hyphens, underscores, and dots.
 */
final readonly class Sku implements Stringable
{
    public string $value;

    public function __construct(string $value)
    {
        $value = strtoupper(trim($value));

        if (! preg_match('/^[A-Z0-9][A-Z0-9._-]*$/', $value)) {
            throw new InvalidArgumentException("Invalid SKU [{$value}].");
        }

        $this->value = $value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
