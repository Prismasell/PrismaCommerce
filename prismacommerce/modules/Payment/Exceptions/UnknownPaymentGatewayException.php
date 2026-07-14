<?php

namespace Modules\Payment\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a payment gateway code is not registered.
 */
class UnknownPaymentGatewayException extends CommerceException
{
    public static function for(string $code): self
    {
        return new self("No payment gateway registered for code [{$code}].");
    }
}
