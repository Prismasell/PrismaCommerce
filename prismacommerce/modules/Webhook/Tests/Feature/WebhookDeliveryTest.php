<?php

namespace Modules\Webhook\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Modules\Commerce\Contracts\WebhookPublisherContract;
use Modules\Webhook\Enums\WebhookDeliveryStatus;
use Modules\Webhook\Jobs\DeliverWebhookJob;
use Modules\Webhook\Models\WebhookDelivery;
use Modules\Webhook\Models\WebhookSubscription;
use Modules\Webhook\Services\WebhookPublisher;
use Modules\Webhook\Services\WebhookSender;
use Tests\TestCase;

class WebhookDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_is_bound_as_the_kernel_publisher(): void
    {
        $this->assertInstanceOf(WebhookPublisher::class, app(WebhookPublisherContract::class));
    }

    public function test_publish_creates_deliveries_and_jobs_for_matching_subscriptions_only(): void
    {
        Bus::fake();

        $this->subscription(['commerce.order.created']);
        $this->subscription(['commerce.order.confirmed']); // not matching
        $this->subscription(['*']); // matching

        app(WebhookPublisherContract::class)->publish('commerce.order.created', ['order_id' => 'ord_1']);

        $this->assertSame(2, WebhookDelivery::query()->count());
        Bus::assertDispatchedTimes(DeliverWebhookJob::class, 2);
    }

    public function test_sender_signs_and_marks_delivered_on_success(): void
    {
        Http::fake(['*' => Http::response('', 200)]);
        $subscription = $this->subscription(['*']);
        $delivery = $this->delivery($subscription);

        $this->assertTrue(app(WebhookSender::class)->attempt($delivery));

        $delivery->refresh();
        $this->assertSame(WebhookDeliveryStatus::Delivered, $delivery->status);
        $this->assertSame(200, $delivery->response_code);
        $this->assertSame(1, $delivery->attempts);

        Http::assertSent(function ($request): bool {
            return $request->hasHeader('X-Prisma-Signature')
                && str_starts_with($request->header('X-Prisma-Signature')[0], 'sha256=')
                && $request->header('X-Prisma-Event')[0] === 'commerce.order.created';
        });
    }

    public function test_sender_marks_failed_and_schedules_retry_on_error(): void
    {
        Http::fake(['*' => Http::response('nope', 500)]);
        $subscription = $this->subscription(['*']);
        $delivery = $this->delivery($subscription);

        $this->assertFalse(app(WebhookSender::class)->attempt($delivery));

        $delivery->refresh();
        $this->assertSame(WebhookDeliveryStatus::Failed, $delivery->status);
        $this->assertSame(1, $delivery->attempts);
        $this->assertNotNull($delivery->next_attempt_at); // scheduled for retry
    }

    public function test_retries_stop_after_max_attempts(): void
    {
        config()->set('prisma-webhooks.max_attempts', 2);
        Http::fake(['*' => Http::response('nope', 500)]);
        $subscription = $this->subscription(['*']);
        $delivery = $this->delivery($subscription);

        app(WebhookSender::class)->attempt($delivery); // attempt 1 -> retry scheduled
        app(WebhookSender::class)->attempt($delivery->fresh()); // attempt 2 -> exhausted

        $delivery->refresh();
        $this->assertSame(2, $delivery->attempts);
        $this->assertNull($delivery->next_attempt_at); // no more retries
    }

    public function test_retry_command_resends_due_deliveries(): void
    {
        Http::fake(['*' => Http::response('', 200)]);
        $subscription = $this->subscription(['*']);
        $delivery = $this->delivery($subscription, [
            'status' => WebhookDeliveryStatus::Failed,
            'attempts' => 1,
            'next_attempt_at' => now()->subMinute(),
        ]);

        $this->artisan('webhooks:retry')->assertSuccessful();

        $this->assertSame(WebhookDeliveryStatus::Delivered, $delivery->fresh()->status);
    }

    /**
     * @param  array<int, string>  $events
     */
    private function subscription(array $events): WebhookSubscription
    {
        return WebhookSubscription::query()->create([
            'url' => 'https://example.test/hook',
            'secret' => 'shh-'.uniqid(),
            'events' => $events,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function delivery(WebhookSubscription $subscription, array $attributes = []): WebhookDelivery
    {
        return $subscription->deliveries()->create(array_merge([
            'event' => 'commerce.order.created',
            'payload' => ['order_id' => 'ord_1'],
        ], $attributes));
    }
}
