<?php

namespace Modules\Inventory\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a reservation is requested for more stock than is available, so
 * checkout cannot oversell. A commerce-domain exception callers can catch
 * uniformly.
 */
class InsufficientStockException extends CommerceException
{
    public static function for(string $sku, int $requested, int $available): self
    {
        return new self("Insufficient stock for SKU [{$sku}]: requested {$requested}, available {$available}.");
    }
}
