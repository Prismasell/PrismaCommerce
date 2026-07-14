<?php

namespace Modules\Order\Services;

use Modules\Order\Models\Order;

/**
 * Generates human-friendly, sequential order numbers (e.g. PC-000001). The
 * numeric sequence is derived from the orders table; the orders.order_number
 * unique index is the final guard against collisions.
 */
class OrderNumberGenerator
{
    public function next(): string
    {
        $prefix = (string) config('prisma-commerce.order_number_prefix', 'PC');
        $sequence = (int) Order::query()->max('id') + 1;

        return sprintf('%s-%06d', $prefix, $sequence);
    }
}
