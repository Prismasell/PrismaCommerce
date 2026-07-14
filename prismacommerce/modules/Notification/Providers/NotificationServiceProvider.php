<?php

namespace Modules\Notification\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Notification\Channels\DatabaseNotificationChannel;
use Modules\Notification\Channels\LogNotificationChannel;
use Modules\Notification\Services\NotificationChannelRegistry;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NotificationChannelRegistry::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        // Built-in channels. Database is the default; plugins register more
        // (mail, SMS, push) against the same registry.
        $registry = $this->app->make(NotificationChannelRegistry::class);
        $registry->register(DatabaseNotificationChannel::KEY, DatabaseNotificationChannel::class, default: true);
        $registry->register(LogNotificationChannel::KEY, LogNotificationChannel::class);
    }
}
