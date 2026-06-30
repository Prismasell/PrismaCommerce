<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\ShippingQuote;

/**
 * Shipping provider operations, normalized across carriers. Implemented by
 * shipping plugins (M1B-14+).
 */
interface ShippingProviderContract
{
    /**
     * @param  array<string, mixed>  $parcel  Weight/dimensions/items summary.
     * @return array<int, ShippingQuote>
     */
    public function quote(Address $destination, array $parcel): array;

    /**
     * Create a shipment for an order and return the shipment's public id.
     */
    public function createShipment(string $orderId, string $service): string;

    /**
     * @return array<string, mixed> Normalized tracking status.
     */
    public function track(string $shipmentId): array;
}
