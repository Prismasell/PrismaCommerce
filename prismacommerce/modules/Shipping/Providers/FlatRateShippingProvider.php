<?php

namespace Modules\Shipping\Providers;

use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PublicId;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Shipping\Enums\ShipmentStatus;

/**
 * Built-in flat-rate shipping provider: one configured rate for all
 * destinations. The default provider so the platform always has a working
 * shipping option and a reference implementation of ShippingProviderContract.
 * Real carrier integrations (live rates, labels, tracking) are plugins.
 */
class FlatRateShippingProvider implements ShippingProviderContract
{
    public const CODE = 'flat_rate';

    public function quote(Address $destination, array $parcel): array
    {
        $rateMinor = (int) config('prisma-shipping.flat_rate.amount_minor', 500);
        $currency = (string) config('prisma-shipping.flat_rate.currency', 'USD');
        $service = (string) config('prisma-shipping.flat_rate.service', 'standard');
        $label = (string) config('prisma-shipping.flat_rate.label', 'Standard Shipping');

        return [
            new ShippingQuote($service, $label, Money::of($rateMinor, $currency)),
        ];
    }

    public function createShipment(string $orderId, string $service): string
    {
        return (string) PublicId::generate('shp');
    }

    /**
     * @return array<string, mixed>
     */
    public function track(string $shipmentId): array
    {
        return [
            'shipment_id' => $shipmentId,
            'status' => ShipmentStatus::LabelCreated->value,
            'provider' => self::CODE,
        ];
    }
}
