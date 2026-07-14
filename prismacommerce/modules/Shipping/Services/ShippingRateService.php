<?php

namespace Modules\Shipping\Services;

use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\ShippingQuote;

/**
 * Aggregates shipping rate quotes across every registered provider. Checkout
 * (M1B-15) presents the combined list of options to the customer.
 */
class ShippingRateService
{
    public function __construct(
        private readonly ShippingProviderRegistry $registry,
    ) {}

    /**
     * @param  array<string, mixed>  $parcel
     * @return array<int, ShippingQuote>
     */
    public function quotes(Address $destination, array $parcel): array
    {
        $quotes = [];

        foreach ($this->registry->all() as $provider) {
            foreach ($provider->quote($destination, $parcel) as $quote) {
                $quotes[] = $quote;
            }
        }

        return $quotes;
    }
}
