<?php

namespace App\Prisma\Modules\Providers;

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use App\Prisma\Modules\Data\ModuleManifest;
use App\Prisma\Modules\ModuleManifestLoader;
use App\Prisma\Modules\ModuleRegistry;
use Illuminate\Support\ServiceProvider;

class ModuleRegistryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(base_path('config/prisma-modules.php'), 'prisma-modules');

        $this->app->singleton(ModuleManifestLoader::class);
        $this->app->singleton(ModuleRegistryContract::class, ModuleRegistry::class);
        $this->app->alias(ModuleRegistryContract::class, 'prisma.modules');
    }

    public function boot(): void
    {
        $this->registerModuleProviders();
    }

    /**
     * Register the service providers declared by each enabled module, in
     * dependency order so that lower-layer modules (e.g. Core) are always
     * registered before the modules that depend on them.
     */
    private function registerModuleProviders(): void
    {
        $registry = $this->app->make(ModuleRegistryContract::class);

        $registry->ordered()->each(function (ModuleManifest $manifest): void {
            foreach ($manifest->providers as $provider) {
                if (class_exists($provider)) {
                    $this->app->register($provider);
                }
            }
        });
    }
}
