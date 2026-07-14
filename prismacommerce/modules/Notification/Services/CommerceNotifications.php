<?php

namespace Modules\Notification\Services;

use Modules\Commerce\Support\Notification;

/**
 * Builders for commerce notifications — the notification contracts for order,
 * cart, and customer events. They shape a domain event payload into a
 * channel-agnostic Notification. Order builders are wired now; cart/customer
 * builders are the extension points for later flows.
 */
class CommerceNotifications
{
    /**
     * @param  array<string, mixed>  $payload  OrderPlacedEvent payload.
     */
    public function orderPlaced(array $payload): Notification
    {
        return new Notification(
            type: 'order.placed',
            recipient: $this->recipient($payload),
            data: $payload,
            subject: 'Your order '.($payload['order_number'] ?? '').' has been placed.',
        );
    }

    /**
     * @param  array<string, mixed>  $payload  OrderStateChangedEvent payload.
     */
    public function orderStatusChanged(array $payload): Notification
    {
        $state = (string) ($payload['to'] ?? 'updated');

        return new Notification(
            type: 'order.'.$state,
            recipient: $this->recipient($payload),
            data: $payload,
            subject: 'Your order is now '.$state.'.',
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function recipient(array $payload): array
    {
        // Email resolution arrives with customer accounts; carry the identifiers
        // available today.
        return array_filter([
            'order_id' => $payload['order_id'] ?? null,
            'customer_id' => $payload['customer_id'] ?? null,
        ], fn ($value): bool => $value !== null);
    }
}
