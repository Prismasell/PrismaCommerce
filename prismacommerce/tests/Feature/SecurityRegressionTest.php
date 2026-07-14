<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Api\Contracts\WebhookSignerContract;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;
use Tests\TestCase;

/**
 * M1B-20 regression: security invariants across the commerce surface —
 * authorization on the admin API, public-id-only exposure, and webhook signature
 * verification.
 */
class SecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_requires_authentication(): void
    {
        $this->getJson('/api/v1/admin/diagnostics')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_storefront_exposes_public_ids_not_internal_fields(): void
    {
        Product::query()->create(['name' => 'Shoe', 'slug' => 'shoe', 'status' => 'active', 'store_id' => 1]);

        $product = $this->getJson('/api/v1/store/products')->assertSuccessful()->json('data.0');

        $this->assertStringStartsWith('prod_', $product['id']);
        $this->assertArrayNotHasKey('store_id', $product);
    }

    public function test_order_confirmation_does_not_leak_customer_or_internal_data(): void
    {
        $order = Order::query()->create([
            'order_number' => 'PC-000001',
            'customer_id' => 'cust_secret',
            'source_reference' => 'idem-secret',
            'currency' => 'USD',
            'grand_total_minor' => 1000,
            'snapshot' => ['internal' => true],
            'placed_at' => now(),
        ]);

        $data = $this->getJson("/api/v1/store/orders/{$order->public_id}")->assertSuccessful()->json('data');

        $this->assertArrayNotHasKey('customer_id', $data);
        $this->assertArrayNotHasKey('source_reference', $data);
        $this->assertArrayNotHasKey('snapshot', $data);
    }

    public function test_webhook_signatures_verify_and_reject_tampering(): void
    {
        $signer = app(WebhookSignerContract::class);
        $payload = '{"event":"commerce.order.created"}';

        $signature = $signer->sign($payload, 'secret');

        $this->assertStringStartsWith('sha256=', $signature);
        $this->assertTrue($signer->verify($payload, 'secret', $signature));
        $this->assertFalse($signer->verify($payload.'tampered', 'secret', $signature));
        $this->assertFalse($signer->verify($payload, 'wrong-secret', $signature));
    }
}
