<?php

namespace Modules\Api\Contracts;

interface WebhookSignerContract
{
    /**
     * Produce a signature header value for a webhook payload.
     */
    public function sign(string $payload, string $secret): string;

    /**
     * Constant-time verification of a signature against a payload.
     */
    public function verify(string $payload, string $secret, string $signature): bool;
}
