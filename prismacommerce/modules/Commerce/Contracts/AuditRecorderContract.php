<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Data\AuditEntry;

/**
 * Records audit entries. The kernel ships the contract only; a persistent
 * recorder (writing to an audit_logs table) is provided by a later milestone.
 */
interface AuditRecorderContract
{
    public function record(AuditEntry $entry): void;
}
