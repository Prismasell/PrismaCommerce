<?php

namespace Modules\Shipping\Enums;

/**
 * Normalized shipment states (frozen Commerce State Machines contract). Carrier
 * updates are normalized onto these through the ShippingProviderContract.
 */
enum ShipmentStatus: string
{
    case PendingLabel = 'pending_label';
    case LabelCreated = 'label_created';
    case Shipped = 'shipped';
    case InTransit = 'in_transit';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case DeliveryFailed = 'delivery_failed';
    case ReturnedToSender = 'returned_to_sender';
    case Cancelled = 'cancelled';
}
