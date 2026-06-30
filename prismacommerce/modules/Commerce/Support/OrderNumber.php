<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;
use Stringable;

/**
 * Human-facing order number value object, distinct from the order's internal id
 * and public id. Format: <prefix>-<digits>, e.g. PC-10001.
 */
final readonly class OrderNumber implements Stringable
{
    public function __construct(public string $value)
    {
        if (! preg_match('/^[A-Z][A-Z0-9]*-\d{3,}$/', $value)) {
            throw new InvalidArgumentException("Invalid order number [{$value}].");
        }
    }

    public static function make(string $prefix, int $sequence, int $pad = 5): self
    {
        $prefix = strtoupper($prefix);

        if (! preg_match('/^[A-Z][A-Z0-9]*$/', $prefix)) {
            throw new InvalidArgumentException("Invalid order number prefix [{$prefix}].");
        }

        return new self($prefix.'-'.str_pad((string) $sequence, $pad, '0', STR_PAD_LEFT));
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
