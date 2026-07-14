<?php

namespace Modules\Webhook\Services;

use Modules\Commerce\Contracts\WebhookPublisherContract;
use Modules\Webhook\Jobs\DeliverWebhookJob;
use Modules\Webhook\Models\WebhookDelivery;
use Modules\Webhook\Models\WebhookSubscription;

/**
 * Implements the kernel WebhookPublisherContract. Fans a versioned commerce event
 * out to every active subscription that subscribes to it, recording a delivery
 * log row and queuing a signed delivery for each.
 */
class WebhookPublisher implements WebhookPublisherContract
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function publish(string $event, array $payload): void
    {
        $subscriptions = WebhookSubscription::query()->active()->get()
            ->filter(fn (WebhookSubscription $subscription): bool => $subscription->subscribesTo($event));

        foreach ($subscriptions as $subscription) {
            $delivery = WebhookDelivery::query()->create([
                'webhook_subscription_id' => $subscription->id,
                'event' => $event,
                'payload' => $payload,
            ]);

            DeliverWebhookJob::dispatch($delivery->id);
        }
    }
}
