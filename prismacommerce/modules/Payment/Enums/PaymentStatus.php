<?php

namespace Modules\Payment\Enums;

/**
 * Normalized payment states (frozen Commerce State Machines contract). Provider
 * raw statuses are mapped onto these so platform behavior never depends on a
 * particular provider's vocabulary; the raw status is preserved as metadata.
 */
enum PaymentStatus: string
{
    case Pending = 'pending';
    case RequiresAction = 'requires_action';
    case Authorized = 'authorized';
    case PartiallyCaptured = 'partially_captured';
    case Paid = 'paid';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';
    case PartiallyRefunded = 'partially_refunded';

    public function isSuccessful(): bool
    {
        return $this === self::Paid;
    }
}
