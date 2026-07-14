<?php

namespace Modules\Notification\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\NotifierContract;
use Modules\Notification\Channels\DatabaseNotificationChannel;
use Modules\Notification\Channels\LogNotificationChannel;
use Modules\Notification\Listeners\OrderNotificationListener;
use Modules\Notification\Services\NotificationChannelRegistry;
use Modules\Notification\Services\NotificationDispatcher;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NotificationChannelRegistry::class);
        $this->app->singleton(NotifierContract::class, NotificationDispatcher::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        // Built-in channels. Database is the default; plugins register more
        // (mail, SMS, push) against the same registry.
        $registry = $this->app->make(NotificationChannelRegistry::class);
        $registry->register(DatabaseNotificationChannel::KEY, DatabaseNotificationChannel::class, default: true);
        $registry->register(LogNotificationChannel::KEY, LogNotificationChannel::class);

        // Bridge order events to notifications.
        Event::listen(OrderPlacedEvent::class, [OrderNotificationListener::class, 'handleOrderPlaced']);
        Event::listen(OrderStateChangedEvent::class, [OrderNotificationListener::class, 'handleStateChanged']);
    }
}
