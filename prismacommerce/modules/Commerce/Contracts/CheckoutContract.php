<?php

namespace Modules\Commerce\Contracts;

/**
 * Orchestrates checkout from a cart to an order: validates the cart, customer,
 * addresses, tax, shipping, and payment selection, enforces an idempotency key,
 * and creates the order. Implemented by the Checkout module (M1B-15).
 */
interface CheckoutContract
{
    /**
     * Validate that the cart is ready for checkout.
     *
     * @return array<string, mixed> Validation result (e.g. ['valid' => bool, 'errors' => []]).
     */
    public function validate(string $cartId): array;

    /**
     * Place the order for a cart and return the new order's public id. The
     * idempotency key makes repeated submissions safe.
     *
     * @param  array<string, mixed>  $payload  Customer, addresses, shipping, and payment selection.
     */
    public function place(string $cartId, array $payload, string $idempotencyKey): string;
}
