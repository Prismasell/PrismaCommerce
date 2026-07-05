<?php

namespace Modules\Cart\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a cart id does not resolve to an active cart.
 */
class CartNotFoundException extends CommerceException
{
    public static function for(string $cartId): self
    {
        return new self("Cart [{$cartId}] not found.");
    }
}
