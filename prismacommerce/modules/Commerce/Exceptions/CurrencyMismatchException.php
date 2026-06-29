<?php

namespace Modules\Commerce\Exceptions;

class CurrencyMismatchException extends CommerceException
{
    public static function between(string $left, string $right): self
    {
        return new self("Cannot operate on money in different currencies [{$left}] and [{$right}].");
    }
}
