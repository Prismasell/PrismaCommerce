<?php

namespace Modules\Settings\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Settings\Contracts\SettingsExporterContract;
use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Settings\Data\SettingDefinition;
use Modules\Settings\Http\Controllers\PublicSettingsController;
use Modules\Settings\Services\SettingsExporter;
use Modules\Settings\Services\SettingsRegistry;
use Modules\Settings\Services\SettingsRepository;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/settings.php', 'prisma-settings');

        $this->app->singleton(SettingsRegistryContract::class, SettingsRegistry::class);
        $this->app->singleton(SettingsRepositoryContract::class, SettingsRepository::class);
        $this->app->singleton(SettingsExporterContract::class, SettingsExporter::class);
        $this->app->alias(SettingsRepositoryContract::class, 'prisma.settings');
    }

    public function boot(): void
    {
        $registry = $this->app->make(SettingsRegistryContract::class);

        foreach ((array) config('prisma-settings.definitions', []) as $definition) {
            $registry->register(SettingDefinition::fromArray($definition));
        }

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'settings');

        $this->registerPublicApiRoute();
    }

    /**
     * Minimal public settings endpoint. M1A-08 will formalize versioning, the
     * response envelope, and rate limiting for the API foundation.
     */
    private function registerPublicApiRoute(): void
    {
        Route::get('api/v1/settings/public', PublicSettingsController::class)
            ->name('prisma.settings.public');
    }
}
