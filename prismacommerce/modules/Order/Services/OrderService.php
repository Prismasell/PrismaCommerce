<?php

namespace Modules\Order\Services;

use Illuminate\Support\Facades\DB;
use Modules\Commerce\Contracts\CartContract;
use Modules\Commerce\Contracts\OrderContract;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\Snapshot;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;
use Modules\Order\Exceptions\CannotPlaceOrderException;
use Modules\Order\Exceptions\OrderNotFoundException;
use Modules\Order\Models\Order;

/**
 * Implements the kernel OrderContract. Orders capture immutable snapshots at
 * placement and never recompute totals from mutable product/pricing/tax records.
 * All status changes go through the order state machine, write append-only
 * history, and emit a versioned event after the durable change.
 */
class OrderService implements OrderContract
{
    public function __construct(
        private readonly CartContract $carts,
        private readonly OrderStateMachine $states,
        private readonly OrderNumberGenerator $numbers,
    ) {}

    /**
     * Create an order from a cart's priced snapshot. Not part of the kernel
     * contract — checkout (M1B-15) is the caller. A repeated `reference` returns
     * the existing order so duplicate submits never create duplicate orders.
     *
     * @param  array<string, mixed>  $context  Optional actor + reference (idempotency).
     */
    public function createFromCart(string $cartId, array $context = []): string
    {
        $reference = $context['reference'] ?? null;

        if ($reference !== null) {
            $existing = Order::query()->where('source_reference', $reference)->first();

            if ($existing !== null) {
                return $existing->public_id;
            }
        }

        $priced = $this->carts->find($cartId) === null ? null : $this->carts->price($cartId);

        if ($priced === null || $priced['lines'] === []) {
            throw CannotPlaceOrderException::emptyCart($cartId);
        }

        $actor = (string) ($context['actor'] ?? 'system');

        // Checkout (M1B-15) supplies shipping/payment context; shipping is added
        // to the grand total and both are captured in the immutable snapshot.
        $shippingMinor = (int) ($context['shipping_amount_minor'] ?? 0);
        $grandTotal = (int) $priced['totals']['grand_total_minor'] + $shippingMinor;
        $paymentStatus = (string) ($context['payment_status'] ?? 'pending');

        $snapshotData = $priced;
        $snapshotData['shipping'] = $context['shipping'] ?? [
            'amount_minor' => $shippingMinor,
            'currency' => $priced['currency'],
        ];

        if (isset($context['payment'])) {
            $snapshotData['payment'] = $context['payment'];
        }

        $order = DB::transaction(function () use ($priced, $reference, $actor, $grandTotal, $paymentStatus, $snapshotData): Order {
            $order = Order::query()->create([
                'order_number' => $this->numbers->next(),
                'source_reference' => $reference,
                'customer_id' => $priced['customer_id'],
                'currency' => $priced['currency'],
                'status' => OrderStatus::Pending,
                'payment_status' => $paymentStatus,
                'subtotal_minor' => $priced['totals']['subtotal_minor'],
                'tax_minor' => $priced['totals']['tax_minor'],
                'grand_total_minor' => $grandTotal,
                'snapshot' => Snapshot::capture($snapshotData)->toArray(),
                'placed_at' => now(),
            ]);

            foreach ($priced['lines'] as $line) {
                $order->items()->create([
                    'variant_id' => $line['variant_id'],
                    'sku' => $line['sku'] ?? null,
                    'quantity' => $line['quantity'],
                    'unit_price_minor' => $line['unit_price_minor'],
                    'line_subtotal_minor' => $line['line_subtotal_minor'],
                    'currency' => $line['currency'],
                    'snapshot' => Snapshot::capture($line)->toArray(),
                ]);
            }

            $this->recordHistory($order, null, OrderStatus::Pending->value, $actor, 'order placed');

            return $order;
        });

        event(OrderPlacedEvent::fromOrder($order));

        return $order->public_id;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $orderId): ?array
    {
        $order = Order::query()->with('items')->where('public_id', $orderId)->first();

        return $order === null ? null : $this->toReadModel($order);
    }

    /**
     * The public id of the order previously placed under this idempotency
     * reference, or null. Lets checkout short-circuit duplicate submits.
     */
    public function orderIdForReference(string $reference): ?string
    {
        return Order::query()->where('source_reference', $reference)->value('public_id');
    }

    public function transition(string $orderId, string $toState): string
    {
        return $this->applyTransition($this->orderOrFail($orderId), $toState, 'system', null);
    }

    public function cancel(string $orderId, ?string $reason = null): void
    {
        $this->applyTransition($this->orderOrFail($orderId), OrderStatus::Cancelled->value, 'system', $reason);
    }

    public function refund(string $orderId, Money $amount, ?string $reason = null): string
    {
        $order = $this->orderOrFail($orderId);

        if ($amount->currency !== $order->currency
            || ! $amount->isPositive()
            || $amount->minorUnits > $order->grand_total_minor) {
            throw CannotPlaceOrderException::invalidRefund($orderId);
        }

        return $order->refunds()->create([
            'amount_minor' => $amount->minorUnits,
            'currency' => $amount->currency,
            'reason' => $reason,
            'status' => 'requested',
        ])->public_id;
    }

    private function applyTransition(Order $order, string $toState, string $actor, ?string $reason): string
    {
        $from = $order->status->value;
        $to = $this->states->machine()->transition($from, $toState);

        DB::transaction(function () use ($order, $from, $to, $actor, $reason): void {
            $order->update(['status' => $to]);
            $this->recordHistory($order, $from, $to, $actor, $reason);
        });

        event(new OrderStateChangedEvent($order->public_id, $from, $to, $actor));

        return $to;
    }

    private function recordHistory(Order $order, ?string $from, string $to, string $actor, ?string $reason): void
    {
        $order->statusHistory()->create([
            'from_status' => $from,
            'to_status' => $to,
            'actor' => $actor,
            'reason' => $reason,
        ]);
    }

    private function orderOrFail(string $orderId): Order
    {
        return Order::query()->where('public_id', $orderId)->first()
            ?? throw OrderNotFoundException::for($orderId);
    }

    /**
     * @return array<string, mixed>
     */
    private function toReadModel(Order $order): array
    {
        return [
            'id' => $order->public_id,
            'order_number' => $order->order_number,
            'customer_id' => $order->customer_id,
            'currency' => $order->currency,
            'status' => $order->status->value,
            'payment_status' => $order->payment_status,
            'fulfillment_status' => $order->fulfillment_status,
            'totals' => [
                'subtotal_minor' => $order->subtotal_minor,
                'tax_minor' => $order->tax_minor,
                'grand_total_minor' => $order->grand_total_minor,
                'currency' => $order->currency,
            ],
            'items' => $order->items->map(fn ($item): array => [
                'id' => $item->public_id,
                'variant_id' => $item->variant_id,
                'sku' => $item->sku,
                'quantity' => $item->quantity,
                'unit_price_minor' => $item->unit_price_minor,
                'line_subtotal_minor' => $item->line_subtotal_minor,
            ])->all(),
            'placed_at' => $order->placed_at?->toIso8601String(),
        ];
    }
}
