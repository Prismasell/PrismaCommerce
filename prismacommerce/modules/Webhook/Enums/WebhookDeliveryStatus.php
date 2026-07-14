<?php

namespace Modules\Webhook\Enums;

/**
 * Lifecycle of a single webhook delivery attempt record.
 */
enum WebhookDeliveryStatus: string
{
    case Pending = 'pending';
    case Delivered = 'delivered';
    case Failed = 'failed';
}
