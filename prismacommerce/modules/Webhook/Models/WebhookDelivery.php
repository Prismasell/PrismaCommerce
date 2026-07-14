<?php

namespace Modules\Webhook\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Webhook\Enums\WebhookDeliveryStatus;

/**
 * A delivery-attempt log for one event to one subscription. Records the payload,
 * status, attempts, response code, signature, and retry schedule — the audit
 * trail for webhook delivery.
 *
 * @property array<string, mixed> $payload
 * @property WebhookDeliveryStatus $status
 * @property int $attempts
 */
class WebhookDelivery extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'webhook_subscription_id',
        'event',
        'payload',
        'status',
        'attempts',
        'response_code',
        'signature',
        'last_error',
        'next_attempt_at',
        'delivered_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'status' => WebhookDeliveryStatus::class,
        'attempts' => 'integer',
        'response_code' => 'integer',
        'next_attempt_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
        'attempts' => 0,
    ];

    public function publicIdPrefix(): string
    {
        return 'whd';
    }

    /**
     * @return BelongsTo<WebhookSubscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(WebhookSubscription::class, 'webhook_subscription_id');
    }

    /**
     * The signed envelope sent to the subscriber.
     *
     * @return array<string, mixed>
     */
    public function envelope(): array
    {
        return [
            'id' => $this->public_id,
            'event' => $this->event,
            'created_at' => ($this->created_at ?? now())->toIso8601String(),
            'data' => $this->payload,
        ];
    }
}
