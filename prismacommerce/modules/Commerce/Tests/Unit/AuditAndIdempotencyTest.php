<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\AuditRecorderContract;
use Modules\Commerce\Contracts\IdempotencyStoreContract;
use Modules\Commerce\Data\AuditEntry;
use Modules\Commerce\Data\IdempotencyRecord;
use Tests\TestCase;

class AuditAndIdempotencyTest extends TestCase
{
    public function test_audit_entry_make_sets_timestamp_and_array_shape(): void
    {
        $entry = AuditEntry::make('order.updated', 'order', 'ord_123', 'usr_1', ['status' => ['draft', 'paid']]);

        $this->assertSame('order.updated', $entry->action);
        $this->assertNotNull($entry->occurredAt);
        $this->assertSame('ord_123', $entry->toArray()['subject_id']);
        $this->assertSame(['status' => ['draft', 'paid']], $entry->toArray()['changes']);
    }

    public function test_idempotency_record_scope_key_and_array(): void
    {
        $record = new IdempotencyRecord('usr_1', 'abc-123', 201, '{"ok":true}', now()->toIso8601String());

        $this->assertSame('usr_1:abc-123', $record->scopeKey());
        $this->assertSame(201, $record->toArray()['status_code']);
    }

    public function test_contracts_can_be_implemented_in_memory(): void
    {
        $recorder = new class implements AuditRecorderContract
        {
            public array $entries = [];

            public function record(AuditEntry $entry): void
            {
                $this->entries[] = $entry;
            }
        };

        $store = new class implements IdempotencyStoreContract
        {
            /** @var array<string, IdempotencyRecord> */
            private array $records = [];

            public function find(string $actor, string $key): ?IdempotencyRecord
            {
                return $this->records["{$actor}:{$key}"] ?? null;
            }

            public function remember(IdempotencyRecord $record): void
            {
                $this->records[$record->scopeKey()] = $record;
            }
        };

        $recorder->record(AuditEntry::make('x', 'y', 'z'));
        $store->remember(new IdempotencyRecord('usr_1', 'k', 200, '{}'));

        $this->assertCount(1, $recorder->entries);
        $this->assertNotNull($store->find('usr_1', 'k'));
        $this->assertNull($store->find('usr_1', 'missing'));
    }
}
