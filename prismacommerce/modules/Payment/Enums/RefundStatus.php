<?php

namespace Modules\Payment\Enums;

/**
 * Normalized refund states (frozen Commerce State Machines contract). Refunds
 * are related to but separate from returns.
 */
enum RefundStatus: string
{
    case Requested = 'requested';
    case Approved = 'approved';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
