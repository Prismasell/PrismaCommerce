<?php

namespace Modules\Order\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when an order cannot be created from a cart (missing cart, empty cart,
 * or an otherwise unplaceable state).
 */
class CannotPlaceOrderException extends CommerceException
{
    public static function emptyCart(string $cartId): self
    {
        return new self("Cannot place an order from empty or missing cart [{$cartId}].");
    }

    public static function invalidRefund(string $orderId): self
    {
        return new self("Invalid refund amount for order [{$orderId}].");
    }
}
