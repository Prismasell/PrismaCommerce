<?php

namespace Modules\Checkout\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a cart is not ready for checkout (inactive, empty, or containing an
 * unavailable line). Carries the stable validation error codes.
 */
class CheckoutValidationException extends CommerceException
{
    /**
     * @param  array<int, string>  $errors
     */
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Cart is not ready for checkout: '.implode(', ', $errors));
    }
}
