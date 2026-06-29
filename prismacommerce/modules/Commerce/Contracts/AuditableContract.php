<?php

namespace Modules\Commerce\Contracts;

/**
 * Implemented by entities that can be audited. Exposes the public identifier and
 * the attributes worth recording on an audit entry.
 */
interface AuditableContract
{
    public function auditIdentifier(): string;

    /**
     * @return array<string, mixed>
     */
    public function auditAttributes(): array;
}
