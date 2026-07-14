<?php

namespace Modules\Webhook\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Webhook\Enums\WebhookDeliveryStatus;
use Modules\Webhook\Models\WebhookSubscription;
use Tests\TestCase;

class WebhookModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_gets_public_id_and_defaults_active(): void
    {
        $subscription = WebhookSubscription::query()->create([
            'url' => 'https://example.test/hook',
            'secret' => 'shh',
            'events' => ['commerce.order.created'],
        ]);

        $this->assertStringStartsWith('whsub_', $subscription->public_id);
        $this->assertTrue($subscription->fresh()->is_active);
    }

    public function test_subscribes_to_matches_explicit_and_wildcard(): void
    {
        $explicit = new WebhookSubscription(['events' => ['commerce.order.created']]);
        $this->assertTrue($explicit->subscribesTo('commerce.order.created'));
        $this->assertFalse($explicit->subscribesTo('commerce.order.confirmed'));

        $wildcard = new WebhookSubscription(['events' => ['*']]);
        $this->assertTrue($wildcard->subscribesTo('commerce.order.anything'));
    }

    public function test_delivery_defaults_and_envelope(): void
    {
        $subscription = WebhookSubscription::query()->create([
            'url' => 'https://example.test/hook',
            'secret' => 'shh',
            'events' => ['*'],
        ]);

        $delivery = $subscription->deliveries()->create([
            'event' => 'commerce.order.created',
            'payload' => ['order_id' => 'ord_1'],
        ]);

        $this->assertStringStartsWith('whd_', $delivery->public_id);
        $this->assertSame(WebhookDeliveryStatus::Pending, $delivery->fresh()->status);
        $this->assertSame(0, $delivery->attempts);

        $envelope = $delivery->envelope();
        $this->assertSame('commerce.order.created', $envelope['event']);
        $this->assertSame(['order_id' => 'ord_1'], $envelope['data']);
        $this->assertSame($delivery->public_id, $envelope['id']);
    }
}
