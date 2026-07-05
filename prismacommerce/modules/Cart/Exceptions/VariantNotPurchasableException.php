<?php

namespace Modules\Cart\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when an item is added for a variant that does not resolve to a
 * purchasable variant in the catalog.
 */
class VariantNotPurchasableException extends CommerceException
{
    public static function for(string $variantId): self
    {
        return new self("Variant [{$variantId}] is not purchasable.");
    }
}
