<?php

namespace Modules\Inventory\Enums;

/**
 * Lifecycle of a stock reservation: held while a checkout is in progress, then
 * either committed (stock leaves inventory) or released (stock returns to
 * available).
 */
enum ReservationStatus: string
{
    case Held = 'held';
    case Committed = 'committed';
    case Released = 'released';
}
