<?php

namespace Modules\Webhook\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * An external subscriber's webhook endpoint. `events` is a list of event names to
 * receive, or `['*']` for all. Each subscription has its own secret used to sign
 * deliveries so receivers can verify authenticity.
 *
 * @property array<int, string> $events
 * @property bool $is_active
 */
class WebhookSubscription extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'url',
        'secret',
        'events',
        'is_active',
    ];

    protected $casts = [
        'events' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    public function publicIdPrefix(): string
    {
        return 'whsub';
    }

    /**
     * @return HasMany<WebhookDelivery, $this>
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }

    public function subscribesTo(string $event): bool
    {
        $events = $this->events ?? [];

        return in_array('*', $events, true) || in_array($event, $events, true);
    }

    /**
     * @param  Builder<WebhookSubscription>  $query
     * @return Builder<WebhookSubscription>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
