<?php

namespace Modules\Inventory\Enums;

/**
 * Kinds of entries in the append-only stock movement ledger. Positive quantities
 * add stock (received/adjusted up); negative quantities remove it (committed).
 */
enum StockMovementType: string
{
    case Received = 'received';
    case Committed = 'committed';
    case Released = 'released';
    case Adjusted = 'adjusted';
}
