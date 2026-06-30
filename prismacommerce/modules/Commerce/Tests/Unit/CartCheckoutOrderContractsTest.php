<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\CheckoutContract;
use Modules\Commerce\Contracts\OrderContract;
use Modules\Commerce\Support\Money;
use Tests\TestCase;

class CartCheckoutOrderContractsTest extends TestCase
{
    public function test_cart_checkout_and_order_contracts_are_implementable(): void
    {
        $cart = new class implements CartContract
        {
            public function create(?string $customerId = null, ?string $currency = null): string
            {
                return 'cart_1';
            }

            public function find(string $cartId): ?array
            {
                return ['id' => $cartId, 'items' => []];
            }

            public function addItem(string $cartId, string $variantId, int $quantity): void {}

            public function updateItem(string $cartId, string $itemId, int $quantity): void {}

            public function removeItem(string $cartId, string $itemId): void {}

            public function price(string $cartId): array
            {
                return ['grand_total_minor' => 0];
            }

            public function expire(string $cartId): void {}
        };

        $checkout = new class implements CheckoutContract
        {
            public function validate(string $cartId): array
            {
                return ['valid' => true, 'errors' => []];
            }

            public function place(string $cartId, array $payload, string $idempotencyKey): string
            {
                return 'ord_1';
            }
        };

        $order = new class implements OrderContract
        {
            public function find(string $orderId): ?array
            {
                return ['id' => $orderId, 'state' => 'paid'];
            }

            public function transition(string $orderId, string $toState): string
            {
                return $toState;
            }

            public function refund(string $orderId, Money $amount, ?string $reason = null): string
            {
                return 'ref_1';
            }

            public function cancel(string $orderId, ?string $reason = null): void {}
        };

        $this->assertSame('cart_1', $cart->create());
        $this->assertTrue($checkout->validate('cart_1')['valid']);
        $this->assertSame('ord_1', $checkout->place('cart_1', [], 'idem-1'));
        $this->assertSame('shipped', $order->transition('ord_1', 'shipped'));
        $this->assertSame('ref_1', $order->refund('ord_1', Money::of(500, 'USD')));
    }
}
