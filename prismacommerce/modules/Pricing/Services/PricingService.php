<?php

namespace Modules\Pricing\Services;

use Modules\Commerce\Contracts\PricingContract;
use Modules\Commerce\Support\PriceResult;
use Modules\Pricing\Exceptions\PriceNotFoundException;

/**
 * Implements the kernel PricingContract by resolving a variant's price through
 * the PriceResolver against the default price list.
 */
class PricingService implements PricingContract
{
    public function __construct(
        private readonly PriceResolver $resolver,
    ) {}

    public function resolve(string $variantId, ?string $customerId = null, ?string $currency = null): PriceResult
    {
        return $this->resolver->resolve('variant', $variantId, $currency)
            ?? throw PriceNotFoundException::for($variantId);
    }
}
