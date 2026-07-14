<?php

namespace Modules\Webhook\Console;

use Illuminate\Console\Command;
use Modules\Webhook\Enums\WebhookDeliveryStatus;
use Modules\Webhook\Models\WebhookDelivery;
use Modules\Webhook\Services\WebhookSender;

/**
 * Re-attempts failed webhook deliveries whose backoff window has elapsed. Run on
 * a schedule.
 */
class RetryWebhooksCommand extends Command
{
    protected $signature = 'webhooks:retry';

    protected $description = 'Re-attempt failed webhook deliveries that are due for retry';

    public function handle(WebhookSender $sender): int
    {
        $due = WebhookDelivery::query()
            ->where('status', WebhookDeliveryStatus::Failed->value)
            ->whereNotNull('next_attempt_at')
            ->where('next_attempt_at', '<=', now())
            ->get();

        foreach ($due as $delivery) {
            $sender->attempt($delivery);
        }

        $this->info("Retried {$due->count()} webhook delivery(ies).");

        return self::SUCCESS;
    }
}
