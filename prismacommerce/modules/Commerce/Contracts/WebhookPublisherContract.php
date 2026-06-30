<?php

namespace Modules\Commerce\Contracts;

/**
 * Publishes versioned commerce events to external subscribers with retry-safe
 * payloads and signature metadata. The kernel defines the contract; delivery,
 * retries, and logs are provided by the Commerce Webhooks module (M1B-18),
 * building on the M1A-08 webhook registry and signer.
 */
interface WebhookPublisherContract
{
    /**
     * @param  array<string, mixed>  $payload  Stable IDs/snapshots, not Eloquent models.
     */
    public function publish(string $event, array $payload): void;
}
