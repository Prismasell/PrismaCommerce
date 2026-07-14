<?php

namespace Modules\Checkout\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Checkout\Exceptions\CheckoutFailedException;
use Modules\Checkout\Exceptions\CheckoutValidationException;
use Modules\Checkout\Services\CheckoutService;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\CheckoutContract;
use Modules\Commerce\Contracts\OrderContract;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PaymentResult;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Models\StockItem;
use Modules\Inventory\Services\InventoryService;
use Modules\Order\Models\Order;
use Modules\Payment\Enums\PaymentStatus;
use Modules\Payment\Services\PaymentGatewayRegistry;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Product\Models\Product;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class CheckoutServiceTest extends TestCase
{
    use RefreshDatabase;

    private CheckoutService $checkout;

    protected function setUp(): void
    {
        parent::setUp();

        $this->checkout = app(CheckoutService::class);
    }

    public function test_it_is_bound_as_the_kernel_checkout_contract(): void
    {
        $this->assertInstanceOf(CheckoutService::class, app(CheckoutContract::class));
    }

    public function test_validate_flags_empty_and_unavailable_carts(): void
    {
        $this->assertFalse($this->checkout->validate('cart_missing')['valid']);

        $carts = app(CartContract::class);
        $emptyCart = $carts->create(currency: 'USD');
        $result = $this->checkout->validate($emptyCart);
        $this->assertFalse($result['valid']);
        $this->assertContains('cart_empty', $result['errors']);
    }

    public function test_place_creates_order_reserves_then_commits_stock_and_expires_cart(): void
    {
        $variant = $this->makeVariant('tee-red', 2599);
        app(InventoryService::class)->receive(new Sku('tee-red'), 10);
        $cartId = $this->cartWith($variant, 2);

        $orderId = $this->checkout->place($cartId, $this->payload(), 'idem-1');

        $order = app(OrderContract::class)->find($orderId);
        $this->assertStringStartsWith('ord_', $orderId);
        $this->assertSame('pending', $order['status']); // manual gateway => payment pending
        $this->assertSame(5198, $order['totals']['subtotal_minor']);

        // Reserved during checkout, committed on success: on_hand 10 -> 8, none reserved.
        $stock = StockItem::query()->where('sku', 'TEE-RED')->first();
        $this->assertSame(8, $stock->on_hand);
        $this->assertSame(0, $stock->reserved);

        // Cart is no longer active.
        $this->assertSame('expired', app(CartContract::class)->find($cartId)['status']);
    }

    public function test_paid_gateway_confirms_the_order(): void
    {
        $this->registerPaidGateway();
        $variant = $this->makeVariant('tee-red', 1000);
        $cartId = $this->cartWith($variant, 1);

        $orderId = $this->checkout->place($cartId, $this->payload(['payment_gateway' => 'paid']), 'idem-paid');

        $this->assertSame('confirmed', app(OrderContract::class)->find($orderId)['status']);
        $this->assertSame('paid', Order::query()->where('public_id', $orderId)->value('payment_status'));
    }

    public function test_duplicate_idempotency_key_returns_the_same_order(): void
    {
        $variant = $this->makeVariant('tee-red', 1000);
        $cartId = $this->cartWith($variant, 1);

        $first = $this->checkout->place($cartId, $this->payload(), 'idem-dup');
        $second = $this->checkout->place($cartId, $this->payload(), 'idem-dup');

        $this->assertSame($first, $second);
        $this->assertSame(1, Order::query()->count());
    }

    public function test_payment_failure_releases_reservations_and_creates_no_order(): void
    {
        $this->registerFailingGateway();
        $variant = $this->makeVariant('tee-red', 1000);
        app(InventoryService::class)->receive(new Sku('tee-red'), 5);
        $cartId = $this->cartWith($variant, 2);

        try {
            $this->checkout->place($cartId, $this->payload(['payment_gateway' => 'failing']), 'idem-fail');
            $this->fail('Expected CheckoutFailedException.');
        } catch (CheckoutFailedException) {
            // expected
        }

        $this->assertSame(0, Order::query()->count());
        $stock = StockItem::query()->where('sku', 'TEE-RED')->first();
        $this->assertSame(5, $stock->on_hand);
        $this->assertSame(0, $stock->reserved); // released
    }

    public function test_unavailable_stock_blocks_checkout(): void
    {
        $variant = $this->makeVariant('tee-red', 1000);
        app(InventoryService::class)->receive(new Sku('tee-red'), 1);
        $cartId = $this->cartWith($variant, 3); // wants 3, only 1 on hand

        $this->expectException(CheckoutValidationException::class);
        $this->checkout->place($cartId, $this->payload(), 'idem-short');
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function payload(array $extra = []): array
    {
        return array_merge([
            'shipping_address' => ['line1' => '1 Main St', 'city' => 'NYC', 'country_code' => 'US'],
        ], $extra);
    }

    private function makeVariant(string $sku, int $amountMinor): ProductVariant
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

        return $variant;
    }

    private function cartWith(ProductVariant $variant, int $quantity): string
    {
        $carts = app(CartContract::class);
        $cartId = $carts->create(currency: 'USD');
        $carts->addItem($cartId, $variant->public_id, $quantity);

        return $cartId;
    }

    private function registerPaidGateway(): void
    {
        app(PaymentGatewayRegistry::class)->register('paid', $this->gateway(PaymentStatus::Paid, true));
    }

    private function registerFailingGateway(): void
    {
        app(PaymentGatewayRegistry::class)->register('failing', $this->gateway(PaymentStatus::Failed, false));
    }

    private function gateway(PaymentStatus $status, bool $successful): PaymentGatewayContract
    {
        return new class($status, $successful) implements PaymentGatewayContract
        {
            public function __construct(private PaymentStatus $status, private bool $successful) {}

            public function authorize(Money $amount, array $context): PaymentResult
            {
                return $this->result($amount);
            }

            public function capture(string $reference, ?Money $amount = null): PaymentResult
            {
                return $this->result($amount ?? Money::zero('USD'));
            }

            public function purchase(Money $amount, array $context): PaymentResult
            {
                return $this->result($amount);
            }

            public function void(string $reference): PaymentResult
            {
                return $this->result(Money::zero('USD'));
            }

            public function refund(string $reference, Money $amount): PaymentResult
            {
                return $this->result($amount);
            }

            public function verifyCallback(array $payload): array
            {
                return ['verified' => true];
            }

            private function result(Money $amount): PaymentResult
            {
                return new PaymentResult($this->status->value, $this->successful, $amount, 'pay_test12345');
            }
        };
    }
}
