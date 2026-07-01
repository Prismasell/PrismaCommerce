<?php

namespace Modules\Pricing\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

class PriceNotFoundException extends CommerceException
{
    public static function for(string $variantId): self
    {
        return new self("No price found for variant [{$variantId}].");
    }
}
