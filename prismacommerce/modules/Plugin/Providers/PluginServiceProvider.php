<?php

namespace Modules\Plugin\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Plugin\Contracts\PluginRegistryContract;
use Modules\Plugin\PluginManager;
use Modules\Plugin\PluginManifestLoader;
use Modules\Plugin\PluginRegistry;
use Modules\Plugin\Services\CompatibilityChecker;

class PluginServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/plugins.php', 'prisma-plugins');

        $this->app->singleton(PluginManifestLoader::class);
        $this->app->singleton(PluginRegistryContract::class, PluginRegistry::class);
        $this->app->alias(PluginRegistryContract::class, 'prisma.plugins');

        $this->app->singleton(CompatibilityChecker::class, function (): CompatibilityChecker {
            return new CompatibilityChecker((string) config('prisma-plugins.platform_version', '1.0.0'));
        });

        $this->app->singleton(PluginManager::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'prisma-plugin');

        // Boot installed plugins in isolation. A broken plugin is contained here
        // and never propagates out to crash the platform.
        $this->app->make(PluginManager::class)->boot();
    }
}
