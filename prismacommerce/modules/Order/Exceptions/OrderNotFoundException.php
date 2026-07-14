<?php

namespace Modules\Order\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when an order id does not resolve to an order.
 */
class OrderNotFoundException extends CommerceException
{
    public static function for(string $orderId): self
    {
        return new self("Order [{$orderId}] not found.");
    }
}
