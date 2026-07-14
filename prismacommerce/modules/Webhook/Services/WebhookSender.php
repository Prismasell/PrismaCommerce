<?php

namespace Modules\Webhook\Services;

use Illuminate\Support\Facades\Http;
use Modules\Api\Contracts\WebhookSignerContract;
use Modules\Webhook\Enums\WebhookDeliveryStatus;
use Modules\Webhook\Models\WebhookDelivery;

/**
 * Sends a single webhook delivery: builds the JSON envelope, HMAC-signs it with
 * the subscription secret (reusing the M1A-08 signer), POSTs it, and records the
 * outcome. Failures increment the attempt counter and schedule a backed-off
 * retry until max_attempts is reached.
 */
class WebhookSender
{
    public function __construct(
        private readonly WebhookSignerContract $signer,
    ) {}

    public function attempt(WebhookDelivery $delivery): bool
    {
        $subscription = $delivery->subscription;

        if ($subscription === null || ! $subscription->is_active) {
            $delivery->update([
                'status' => WebhookDeliveryStatus::Failed,
                'last_error' => 'Subscription missing or inactive.',
                'next_attempt_at' => null,
            ]);

            return false;
        }

        $body = json_encode($delivery->envelope(), JSON_THROW_ON_ERROR);
        $signature = $this->signer->sign($body, $subscription->secret);

        $delivery->increment('attempts');

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-Prisma-Event' => $delivery->event,
                'X-Prisma-Signature' => $signature,
                'X-Prisma-Delivery' => $delivery->public_id,
            ])->withBody($body, 'application/json')->post($subscription->url);
        } catch (\Throwable $e) {
            return $this->fail($delivery, $e->getMessage(), null);
        }

        if ($response->successful()) {
            $delivery->update([
                'status' => WebhookDeliveryStatus::Delivered,
                'response_code' => $response->status(),
                'signature' => $signature,
                'delivered_at' => now(),
                'next_attempt_at' => null,
                'last_error' => null,
            ]);

            return true;
        }

        return $this->fail($delivery, "HTTP {$response->status()}", $response->status());
    }

    private function fail(WebhookDelivery $delivery, string $error, ?int $code): bool
    {
        $maxAttempts = (int) config('prisma-webhooks.max_attempts', 5);
        $exhausted = $delivery->attempts >= $maxAttempts;

        $delivery->update([
            'status' => WebhookDeliveryStatus::Failed,
            'response_code' => $code,
            'last_error' => $error,
            'next_attempt_at' => $exhausted ? null : now()->addSeconds($this->backoffSeconds($delivery->attempts)),
        ]);

        return false;
    }

    /**
     * Exponential backoff (60s, 120s, 240s, …) capped at one hour.
     */
    private function backoffSeconds(int $attempts): int
    {
        return (int) min(3600, 60 * (2 ** max(0, $attempts - 1)));
    }
}
