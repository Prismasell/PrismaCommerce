<?php

namespace Modules\Order\Services;

use Modules\Commerce\Support\StateMachine;

/**
 * The frozen order-status state machine (Commerce State Machines contract).
 * order status is a separate dimension from payment_status and
 * fulfillment_status. Runs on the kernel StateMachine.
 */
class OrderStateMachine
{
    /**
     * @var array<string, array<int, string>>
     */
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['processing', 'cancelled'],
        'processing' => ['completed', 'cancelled'],
        'completed' => ['closed'],
        'cancelled' => ['closed'],
        'closed' => [],
    ];

    public function machine(): StateMachine
    {
        return new StateMachine(self::TRANSITIONS);
    }
}
