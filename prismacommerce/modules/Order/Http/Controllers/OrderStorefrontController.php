<?php

namespace Modules\Order\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Commerce\Contracts\OrderContract;

/**
 * Public order confirmation endpoint. The order's public id acts as the
 * capability to view it (as sent to the customer after checkout). Returns a
 * storefront-safe projection — no customer id or internal fields.
 */
class OrderStorefrontController
{
    /**
     * @var array<int, string>
     */
    private const PUBLIC_FIELDS = [
        'id', 'order_number', 'status', 'payment_status', 'fulfillment_status',
        'currency', 'totals', 'items', 'placed_at',
    ];

    public function show(string $orderId, OrderContract $orders): JsonResponse
    {
        $order = $orders->find($orderId);

        if ($order === null) {
            return ApiResponse::error('Order not found.', null, 404);
        }

        return ApiResponse::success(array_intersect_key($order, array_flip(self::PUBLIC_FIELDS)));
    }
}
