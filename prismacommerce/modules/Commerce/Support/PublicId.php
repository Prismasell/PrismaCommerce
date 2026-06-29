<?php

namespace Modules\Commerce\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;
use Stringable;

/**
 * A public-facing identifier, kept separate from internal surrogate primary
 * keys per the Database Standards. Format: <prefix>_<random>, e.g. ord_3kQ9vT…
 * APIs expose these; internal database IDs remain private.
 */
final readonly class PublicId implements Stringable
{
    public function __construct(public string $value)
    {
        if (! preg_match('/^[a-z][a-z0-9]*_[0-9A-Za-z]{8,}$/', $value)) {
            throw new InvalidArgumentException("Invalid public id [{$value}].");
        }
    }

    public static function generate(string $prefix, int $length = 24): self
    {
        if (! preg_match('/^[a-z][a-z0-9]*$/', $prefix)) {
            throw new InvalidArgumentException("Invalid public id prefix [{$prefix}].");
        }

        return new self($prefix.'_'.Str::random(max(8, $length)));
    }

    public function prefix(): string
    {
        return Str::before($this->value, '_');
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
