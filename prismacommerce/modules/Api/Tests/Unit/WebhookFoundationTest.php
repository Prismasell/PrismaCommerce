<?php

namespace Modules\Api\Tests\Unit;

use Modules\Api\Contracts\WebhookEventRegistryContract;
use Modules\Api\Contracts\WebhookSignerContract;
use Modules\Api\Services\HmacWebhookSigner;
use Modules\Api\Services\WebhookEventRegistry;
use Tests\TestCase;

class WebhookFoundationTest extends TestCase
{
    public function test_event_registry_tracks_registered_events(): void
    {
        $registry = new WebhookEventRegistry;
        $registry->register('order.created', 'An order was created.');

        $this->assertTrue($registry->has('order.created'));
        $this->assertSame(['order.created' => 'An order was created.'], $registry->all());
    }

    public function test_foundation_test_event_is_registered_in_the_container(): void
    {
        $this->assertTrue(app(WebhookEventRegistryContract::class)->has('api.test'));
    }

    public function test_hmac_signer_signs_and_verifies(): void
    {
        $signer = new HmacWebhookSigner;
        $signature = $signer->sign('{"id":1}', 'secret');

        $this->assertStringStartsWith('sha256=', $signature);
        $this->assertTrue($signer->verify('{"id":1}', 'secret', $signature));
        $this->assertFalse($signer->verify('{"id":2}', 'secret', $signature));
        $this->assertFalse($signer->verify('{"id":1}', 'wrong-secret', $signature));
    }

    public function test_signer_is_bound_in_the_container(): void
    {
        $this->assertInstanceOf(HmacWebhookSigner::class, app(WebhookSignerContract::class));
    }
}
