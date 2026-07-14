<?php

namespace Modules\Checkout\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when checkout cannot complete after validation — e.g. payment was
 * rejected. Any stock reservations taken during the attempt are released before
 * this is thrown, so a failed checkout never leaves held stock or an order.
 */
class CheckoutFailedException extends CommerceException
{
    public static function paymentRejected(string $status): self
    {
        return new self("Checkout payment was rejected (status: {$status}).");
    }
}
