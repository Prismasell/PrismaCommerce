<?php

namespace Modules\Order\Events;

use Modules\Commerce\Contracts\CommerceEventContract;
use Modules\Commerce\Support\EventName;

/**
 * Emitted after an order status transition is durably recorded
 * (commerce.order.<to>, e.g. commerce.order.confirmed). Events fire after the
 * state change, never before.
 */
class OrderStateChangedEvent implements CommerceEventContract
{
    public function __construct(
        public readonly string $orderId,
        public readonly ?string $from,
        public readonly string $to,
        public readonly ?string $actor = null,
    ) {}

    public function name(): string
    {
        return EventName::make('order', str_replace('_', '-', $this->to));
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'order_id' => $this->orderId,
            'from' => $this->from,
            'to' => $this->to,
            'actor' => $this->actor,
        ];
    }
}
