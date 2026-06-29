<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Snapshot;

/**
 * Implemented by entities that can produce an immutable snapshot of themselves
 * for storage on historical records (e.g. order line items).
 */
interface SnapshotableContract
{
    public function toSnapshot(): Snapshot;
}
