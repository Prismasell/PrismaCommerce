<?php

namespace Modules\Order\Events;

use Modules\Commerce\Contracts\CommerceEventContract;
use Modules\Commerce\Support\EventName;
use Modules\Order\Models\Order;

/**
 * Emitted after an order is durably created (commerce.order.created).
 */
class OrderPlacedEvent implements CommerceEventContract
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $orderNumber,
        public readonly int $grandTotalMinor,
        public readonly string $currency,
    ) {}

    public static function fromOrder(Order $order): self
    {
        return new self($order->public_id, $order->order_number, $order->grand_total_minor, $order->currency);
    }

    public function name(): string
    {
        return EventName::make('order', 'created');
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'order_id' => $this->orderId,
            'order_number' => $this->orderNumber,
            'grand_total_minor' => $this->grandTotalMinor,
            'currency' => $this->currency,
        ];
    }
}
