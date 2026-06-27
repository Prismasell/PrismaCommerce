<?php

namespace Modules\Api\Services;

use Modules\Api\Contracts\WebhookSignerContract;

/**
 * HMAC-SHA256 webhook signing. Produces values of the form `sha256=<hex>` that
 * receivers can verify with the shared secret. Delivery, retries, and logs are
 * out of scope for the foundation (V2).
 */
class HmacWebhookSigner implements WebhookSignerContract
{
    public function sign(string $payload, string $secret): string
    {
        return 'sha256='.hash_hmac('sha256', $payload, $secret);
    }

    public function verify(string $payload, string $secret, string $signature): bool
    {
        return hash_equals($this->sign($payload, $secret), $signature);
    }
}
