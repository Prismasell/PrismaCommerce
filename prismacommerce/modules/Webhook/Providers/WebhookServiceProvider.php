<?php

namespace Modules\Webhook\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\WebhookPublisherContract;
use Modules\Webhook\Console\RetryWebhooksCommand;
use Modules\Webhook\Services\WebhookPublisher;

class WebhookServiceProvider extends ServiceProvider
{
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
    }
}
