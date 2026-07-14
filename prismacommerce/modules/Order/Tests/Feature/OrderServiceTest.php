<?php

namespace Modules\Order\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\OrderContract;
use Modules\Commerce\Exceptions\InvalidStateTransitionException;
use Modules\Commerce\Support\Money;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;
use Modules\Order\Exceptions\CannotPlaceOrderException;
use Modules\Order\Models\Order;
use Modules\Order\Services\OrderService;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    private OrderService $orders;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orders = app(OrderService::class);
    }

    public function test_it_is_bound_as_the_kernel_order_contract(): void
    {
        $this->assertInstanceOf(OrderService::class, app(OrderContract::class));
    }

    public function test_create_from_cart_captures_items_number_history_and_event(): void
    {
        Event::fake([OrderPlacedEvent::class]);
        $cartId = $this->cartWith('tee-red', 2599, 2);

        $orderId = $this->orders->createFromCart($cartId, ['actor' => 'system']);

        $order = $this->orders->find($orderId);
        $this->assertStringStartsWith('ord_', $orderId);
        $this->assertMatchesRegularExpression('/^PC-\d{6}$/', $order['order_number']);
        $this->assertSame('pending', $order['status']);
        $this->assertSame(5198, $order['totals']['grand_total_minor']);
        $this->assertCount(1, $order['items']);
        $this->assertSame(2, $order['items'][0]['quantity']);

        $model = Order::query()->where('public_id', $orderId)->first();
        $this->assertSame(1, $model->statusHistory()->where('to_status', 'pending')->count());

        Event::assertDispatched(OrderPlacedEvent::class);
    }

    public function test_order_snapshot_is_immutable_against_later_price_changes(): void
    {
        $cartId = $this->cartWith('tee-red', 2599, 2);
        $orderId = $this->orders->createFromCart($cartId);

        // Change the underlying price after the order is placed.
        Price::query()->where('priceable_type', 'variant')->update(['amount_minor' => 9999]);

        $order = $this->orders->find($orderId);
        $this->assertSame(5198, $order['totals']['grand_total_minor']);
        $this->assertSame(2599, $order['items'][0]['unit_price_minor']);
    }

    public function test_create_from_cart_is_idempotent_by_reference(): void
    {
        $cartId = $this->cartWith('tee-red', 2599, 1);

        $first = $this->orders->createFromCart($cartId, ['reference' => 'idem-1']);
        $second = $this->orders->createFromCart($cartId, ['reference' => 'idem-1']);

        $this->assertSame($first, $second);
        $this->assertSame(1, Order::query()->count());
    }

    public function test_empty_or_missing_cart_cannot_be_placed(): void
    {
        $this->expectException(CannotPlaceOrderException::class);
        $this->orders->createFromCart('cart_missing');
    }

    public function test_legal_transitions_record_history_and_emit_events(): void
    {
        Event::fake([OrderStateChangedEvent::class]);
        $orderId = $this->orders->createFromCart($this->cartWith('tee-red', 1000, 1));

        $this->assertSame('confirmed', $this->orders->transition($orderId, 'confirmed'));
        $this->assertSame('processing', $this->orders->transition($orderId, 'processing'));
        $this->assertSame('completed', $this->orders->transition($orderId, 'completed'));

        $this->assertSame('completed', $this->orders->find($orderId)['status']);
        $model = Order::query()->where('public_id', $orderId)->first();
        $this->assertSame(4, $model->statusHistory()->count()); // pending + 3
        Event::assertDispatchedTimes(OrderStateChangedEvent::class, 3);
    }

    public function test_illegal_transition_is_rejected(): void
    {
        $orderId = $this->orders->createFromCart($this->cartWith('tee-red', 1000, 1));

        $this->expectException(InvalidStateTransitionException::class);
        $this->orders->transition($orderId, 'completed'); // pending -> completed not allowed
    }

    public function test_cancel_moves_to_cancelled_with_reason(): void
    {
        $orderId = $this->orders->createFromCart($this->cartWith('tee-red', 1000, 1));

        $this->orders->cancel($orderId, 'customer changed mind');

        $model = Order::query()->where('public_id', $orderId)->first();
        $this->assertSame('cancelled', $model->status->value);
        $this->assertSame('customer changed mind', $model->statusHistory()->latest('id')->first()->reason);
    }

    public function test_refund_records_a_request_and_validates_amount(): void
    {
        $orderId = $this->orders->createFromCart($this->cartWith('tee-red', 1000, 2)); // total 2000

        $refundId = $this->orders->refund($orderId, Money::of(500, 'USD'), 'partial');
        $this->assertStringStartsWith('ref_', $refundId);

        $this->expectException(CannotPlaceOrderException::class);
        $this->orders->refund($orderId, Money::of(999999, 'USD')); // exceeds total
    }

    private function cartWith(string $sku, int $amountMinor, int $quantity): string
    {
        $this->seed(DefaultPriceListSeeder::class);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee-'.$sku, 'status' => 'active']);
        $variant = ProductVariant::query()->create(['product_id' => $product->id, 'sku' => $sku]);
        Price::query()->create([
            'price_list_id' => PriceList::query()->default()->first()->id,
            'priceable_type' => 'variant',
            'priceable_id' => $variant->public_id,
            'currency' => 'USD',
            'amount_minor' => $amountMinor,
        ]);

        $carts = app(CartContract::class);
        $cartId = $carts->create(currency: 'USD');
        $carts->addItem($cartId, $variant->public_id, $quantity);

        return $cartId;
    }
}
