<?php

namespace Modules\Payment\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Payment\Gateways\ManualPaymentGateway;
use Modules\Payment\Services\PaymentGatewayRegistry;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayRegistry::class);

        // Convenience binding: the default gateway resolves the kernel contract.
        $this->app->bind(PaymentGatewayContract::class, fn ($app) => $app->make(PaymentGatewayRegistry::class)->default());
    }

    public function boot(): void
    {
        // Register the built-in manual/offline gateway as the default. Plugins
        // register additional gateways against the same registry.
        $this->app->make(PaymentGatewayRegistry::class)
            ->register(ManualPaymentGateway::CODE, ManualPaymentGateway::class, default: true);
    }
}
