<?php

namespace Modules\Shipping\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a shipping provider code is not registered.
 */
class UnknownShippingProviderException extends CommerceException
{
    public static function for(string $code): self
    {
        return new self("No shipping provider registered for code [{$code}].");
    }
}
