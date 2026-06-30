<?php

namespace Modules\Commerce\Contracts;

/**
 * Cart lifecycle and mutation, addressed by public cart id and never relying on
 * Laravel sessions (headless-safe). Pricing/tax snapshots are produced by
 * price(). Implemented by the Cart module (M1B-12).
 */
interface CartContract
{
    /**
     * Create a cart and return its public id.
     */
    public function create(?string $customerId = null, ?string $currency = null): string;

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $cartId): ?array;

    public function addItem(string $cartId, string $variantId, int $quantity): void;

    public function updateItem(string $cartId, string $itemId, int $quantity): void;

    public function removeItem(string $cartId, string $itemId): void;

    /**
     * Re-price the cart and return the priced read model (lines + totals).
     *
     * @return array<string, mixed>
     */
    public function price(string $cartId): array;

    public function expire(string $cartId): void;
}
