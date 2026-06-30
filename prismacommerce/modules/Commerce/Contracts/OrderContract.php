<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Money;

/**
 * Order read access and state coordination. Orders store immutable snapshots and
 * never recompute from mutable product/pricing/tax records. State changes go
 * through the order state machine. Implemented by the Order module (M1B-13).
 */
interface OrderContract
{
    /**
     * @return array<string, mixed>|null Order read model (snapshots + totals).
     */
    public function find(string $orderId): ?array;

    /**
     * Transition the order to a new state and return the resulting state.
     */
    public function transition(string $orderId, string $toState): string;

    /**
     * Refund part or all of an order; returns the refund's public id.
     */
    public function refund(string $orderId, Money $amount, ?string $reason = null): string;

    public function cancel(string $orderId, ?string $reason = null): void;
}
