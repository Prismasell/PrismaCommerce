<?php

namespace Modules\Shipping\Enums;

/**
 * Normalized fulfillment states (frozen Commerce State Machines contract). This
 * is the order's fulfillment dimension, separate from order status and payment
 * status.
 */
enum FulfillmentStatus: string
{
    case Unfulfilled = 'unfulfilled';
    case PartiallyFulfilled = 'partially_fulfilled';
    case Fulfilled = 'fulfilled';
    case OnHold = 'on_hold';
    case Cancelled = 'cancelled';
}
