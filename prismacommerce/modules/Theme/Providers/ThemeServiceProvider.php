<?php

namespace Modules\Theme\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Data\SettingDefinition;
use Modules\Theme\Contracts\ThemeRegistryContract;
use Modules\Theme\Services\CompatibilityChecker;
use Modules\Theme\ThemeManager;
use Modules\Theme\ThemeManifestLoader;
use Modules\Theme\ThemeRegistry;

class ThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/themes.php', 'prisma-themes');

        $this->app->singleton(ThemeManifestLoader::class);
        $this->app->singleton(ThemeRegistryContract::class, ThemeRegistry::class);
        $this->app->alias(ThemeRegistryContract::class, 'prisma.themes');

        $this->app->singleton(CompatibilityChecker::class, function (): CompatibilityChecker {
            return new CompatibilityChecker((string) config('prisma-themes.platform_version', '1.0.0'));
        });

        $this->app->singleton(ThemeManager::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'prisma-theme');

        // Register the active-theme pointer as a setting (Settings loads first).
        $this->app->make(SettingsRegistryContract::class)->register(SettingDefinition::fromArray([
            'key' => (string) config('prisma-themes.active_setting_key', 'theme.active'),
            'group' => 'appearance',
            'type' => 'string',
            'default' => (string) config('prisma-themes.default_theme', 'default'),
            'public' => true,
            'description' => 'The active storefront theme.',
        ]));
    }
}
