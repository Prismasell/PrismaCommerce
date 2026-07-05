<?php

namespace Modules\Order\Enums;

/**
 * The order-status dimension of the frozen order state machine (separate from
 * payment_status and fulfillment_status). See the Commerce State Machines
 * contract.
 */
enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Closed = 'closed';
}
