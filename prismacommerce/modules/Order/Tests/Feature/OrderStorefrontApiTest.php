<?php

namespace Modules\Order\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Order\Models\Order;
use Tests\TestCase;

class OrderStorefrontApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_confirmation_returns_storefront_safe_projection(): void
    {
        $order = Order::query()->create([
            'order_number' => 'PC-000001',
            'customer_id' => 'cust_secret',
            'source_reference' => 'idem-secret',
            'currency' => 'USD',
            'subtotal_minor' => 2000,
            'tax_minor' => 0,
            'grand_total_minor' => 2000,
            'snapshot' => ['internal' => 'data'],
            'placed_at' => now(),
        ]);
        $order->items()->create([
            'variant_id' => 'var_a', 'sku' => 'SKU-A', 'quantity' => 2,
            'unit_price_minor' => 1000, 'line_subtotal_minor' => 2000, 'currency' => 'USD', 'snapshot' => [],
        ]);

        $response = $this->getJson("/api/v1/store/orders/{$order->public_id}")
            ->assertSuccessful()
            ->assertJsonPath('data.order_number', 'PC-000001')
            ->assertJsonPath('data.totals.grand_total_minor', 2000)
            ->assertJsonPath('data.items.0.sku', 'SKU-A');

        $data = $response->json('data');
        // Storefront-safe: no customer id, source reference, or raw snapshot.
        $this->assertArrayNotHasKey('customer_id', $data);
        $this->assertArrayNotHasKey('source_reference', $data);
        $this->assertArrayNotHasKey('snapshot', $data);
    }

    public function test_unknown_order_404s(): void
    {
        $this->getJson('/api/v1/store/orders/ord_missing')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }
}
