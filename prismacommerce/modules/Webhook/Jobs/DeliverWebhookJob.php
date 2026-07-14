<?php

namespace Modules\Webhook\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Webhook\Models\WebhookDelivery;
use Modules\Webhook\Services\WebhookSender;

/**
 * Delivers a single webhook out of band. Carries the delivery id (not the model)
 * so it reloads current state on run.
 */
class DeliverWebhookJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private readonly int $deliveryId) {}

    public function handle(WebhookSender $sender): void
    {
        $delivery = WebhookDelivery::query()->find($this->deliveryId);

        if ($delivery !== null) {
            $sender->attempt($delivery);
        }
    }
}
