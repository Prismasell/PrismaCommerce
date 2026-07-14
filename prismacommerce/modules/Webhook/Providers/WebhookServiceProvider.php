<?php

namespace Modules\Webhook\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Api\Contracts\WebhookEventRegistryContract;
use Modules\Commerce\Contracts\WebhookPublisherContract;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;
use Modules\Webhook\Console\RetryWebhooksCommand;
use Modules\Webhook\Listeners\PublishCommerceEvent;
use Modules\Webhook\Services\WebhookPublisher;

class WebhookServiceProvider extends ServiceProvider
{
    /**
     * The commerce events exposed to webhook subscribers.
     *
     * @var array<string, string>
     */
    private const EVENTS = [
        'commerce.order.created' => 'An order was placed.',
        'commerce.order.confirmed' => 'An order was confirmed.',
        'commerce.order.processing' => 'An order entered processing.',
        'commerce.order.completed' => 'An order was completed.',
        'commerce.order.cancelled' => 'An order was cancelled.',
        'commerce.order.closed' => 'An order was closed.',
    ];

    public function register(): void
    {
        // Publish versioned commerce events to external subscribers.
        $this->app->singleton(WebhookPublisherContract::class, WebhookPublisher::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([RetryWebhooksCommand::class]);
        }

        // Advertise the subscribable commerce events.
        $registry = $this->app->make(WebhookEventRegistryContract::class);

        foreach (self::EVENTS as $event => $description) {
            $registry->register($event, $description);
        }

        // Fan commerce domain events out to subscribers.
        Event::listen(
            [OrderPlacedEvent::class, OrderStateChangedEvent::class],
            PublishCommerceEvent::class,
        );
    }
}
