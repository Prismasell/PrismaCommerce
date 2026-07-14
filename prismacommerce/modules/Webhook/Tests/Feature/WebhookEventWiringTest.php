<?php

namespace Modules\Webhook\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Modules\Api\Contracts\WebhookEventRegistryContract;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Webhook\Enums\WebhookDeliveryStatus;
use Modules\Webhook\Models\WebhookDelivery;
use Modules\Webhook\Models\WebhookSubscription;
use Tests\TestCase;

class WebhookEventWiringTest extends TestCase
{
    use RefreshDatabase;

    public function test_commerce_order_events_are_advertised(): void
    {
        $registry = app(WebhookEventRegistryContract::class);

        $this->assertTrue($registry->has('commerce.order.created'));
        $this->assertTrue($registry->has('commerce.order.cancelled'));
    }

    public function test_a_commerce_event_is_delivered_to_a_subscriber(): void
    {
        Http::fake(['*' => Http::response('', 200)]);

        WebhookSubscription::query()->create([
            'url' => 'https://example.test/hook',
            'secret' => 'shh',
            'events' => ['commerce.order.created'],
        ]);

        // Dispatching the domain event drives the whole pipeline (listener ->
        // publisher -> job -> sender) under the sync queue.
        event(new OrderPlacedEvent('ord_1', 'PC-000001', 1000, 'USD'));

        $delivery = WebhookDelivery::query()->firstOrFail();
        $this->assertSame('commerce.order.created', $delivery->event);
        $this->assertSame(WebhookDeliveryStatus::Delivered, $delivery->status);
        $this->assertSame('ord_1', $delivery->payload['order_id']);
        Http::assertSentCount(1);
    }
}
