<?php

namespace App\Prisma\Modules;

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use App\Prisma\Modules\Data\ModuleManifest;
use App\Prisma\Modules\Exceptions\InvalidModuleManifestException;
use App\Prisma\Modules\Exceptions\ModuleDependencyException;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;

class ModuleRegistry implements ModuleRegistryContract
{
    public function __construct(
        private readonly Filesystem $files,
        private readonly CacheRepository $cache,
        private readonly ModuleManifestLoader $loader,
    ) {
    }

    /**
     * @return Collection<int, ModuleManifest>
     */
    public function all(): Collection
    {
        $cacheKey = config('prisma-modules.cache.key');
        $ttl = (int) config('prisma-modules.cache.ttl', 300);

        if (! (bool) config('prisma-modules.cache.enabled', true)) {
            return $this->discover();
        }

        // Read defensively rather than using remember(): a stale or corrupt
        // cache payload can deserialize into an incomplete object, and since
        // the registry is read during application boot a bad entry would
        // otherwise brick every boot. Rebuild and overwrite when that happens.
        $cached = $this->cache->get($cacheKey);

        if ($cached instanceof Collection) {
            return $cached;
        }

        $modules = $this->discover();
        $this->cache->put($cacheKey, $modules, $ttl);

        return $modules;
    }

    /**
     * @return Collection<int, ModuleManifest>
     */
    public function ordered(): Collection
    {
        $modules = $this->all()->keyBy('slug');

        /** @var array<string, ModuleManifest> $sorted */
        $sorted = [];
        /** @var array<string, true> $resolving */
        $resolving = [];

        $visit = function (string $slug, array $trail) use (&$visit, &$sorted, &$resolving, $modules): void {
            if (array_key_exists($slug, $sorted)) {
                return;
            }

            if (isset($resolving[$slug])) {
                $cycleStart = array_search($slug, $trail, true);
                $cycle = array_slice($trail, $cycleStart === false ? 0 : $cycleStart);
                $cycle[] = $slug;

                throw ModuleDependencyException::circularDependency($cycle);
            }

            $resolving[$slug] = true;

            /** @var ModuleManifest $manifest */
            $manifest = $modules->get($slug);

            foreach ($manifest->dependencies as $dependency) {
                if (! $modules->has($dependency)) {
                    throw ModuleDependencyException::missingDependency($slug, $dependency);
                }

                $visit($dependency, [...$trail, $slug]);
            }

            unset($resolving[$slug]);
            $sorted[$slug] = $manifest;
        };

        // $modules is already sorted by slug (see discover()), giving a
        // deterministic order among modules at the same dependency depth.
        foreach ($modules->keys() as $slug) {
            $visit($slug, []);
        }

        return collect(array_values($sorted));
    }

    public function find(string $slug): ?ModuleManifest
    {
        return $this->all()->first(fn (ModuleManifest $manifest): bool => $manifest->slug === $slug);
    }

    public function has(string $slug): bool
    {
        return $this->find($slug) !== null;
    }

    public function refresh(): void
    {
        $this->cache->forget(config('prisma-modules.cache.key'));
    }

    /**
     * @return Collection<int, ModuleManifest>
     */
    private function discover(): Collection
    {
        $basePath = config('prisma-modules.base_path', base_path('modules'));
        $manifestFilename = config('prisma-modules.manifest_filename', 'module.json');
        $allowedLayers = config('prisma-modules.layers', []);

        if (! $this->files->isDirectory($basePath)) {
            return collect();
        }

        return collect($this->files->directories($basePath))
            ->map(fn (string $modulePath): string => $modulePath.DIRECTORY_SEPARATOR.$manifestFilename)
            ->filter(fn (string $manifestPath): bool => $this->files->exists($manifestPath))
            ->map(fn (string $manifestPath): ?ModuleManifest => $this->loadManifestForDiscovery($manifestPath, $allowedLayers))
            ->filter(fn (?ModuleManifest $manifest): bool => $manifest instanceof ModuleManifest)
            ->filter(fn (ModuleManifest $manifest): bool => $manifest->enabled)
            ->sortBy('slug')
            ->values();
    }

    /**
     * @param  array<int, string>  $allowedLayers
     */
    private function loadManifestForDiscovery(string $manifestPath, array $allowedLayers): ?ModuleManifest
    {
        try {
            return $this->loader->load($manifestPath, $allowedLayers);
        } catch (InvalidModuleManifestException) {
            return null;
        }
    }
}