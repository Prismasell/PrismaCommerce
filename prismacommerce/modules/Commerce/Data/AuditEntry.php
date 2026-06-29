<?php

namespace Modules\Commerce\Data;

/**
 * A single audit record: who did what to which subject, and what changed. The
 * kernel defines the shape; persistence (an audit_logs table + recorder) is
 * provided by a later milestone that owns the table.
 */
final readonly class AuditEntry
{
    /**
     * @param  array<string, mixed>  $changes
     */
    public function __construct(
        public string $action,
        public string $subjectType,
        public string $subjectId,
        public ?string $actorId = null,
        public array $changes = [],
        public ?string $occurredAt = null,
    ) {}

    /**
     * @param  array<string, mixed>  $changes
     */
    public static function make(
        string $action,
        string $subjectType,
        string $subjectId,
        ?string $actorId = null,
        array $changes = [],
    ): self {
        return new self($action, $subjectType, $subjectId, $actorId, $changes, now()->toIso8601String());
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'action' => $this->action,
            'subject_type' => $this->subjectType,
            'subject_id' => $this->subjectId,
            'actor_id' => $this->actorId,
            'changes' => $this->changes,
            'occurred_at' => $this->occurredAt,
        ];
    }
}
