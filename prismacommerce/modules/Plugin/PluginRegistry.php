<?php

namespace Modules\Plugin;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Modules\Plugin\Contracts\PluginRegistryContract;
use Modules\Plugin\Data\PluginManifest;
use Modules\Plugin\Exceptions\InvalidPluginManifestException;

class PluginRegistry implements PluginRegistryContract
{
    public function __construct(
        private readonly Filesystem $files,
        private readonly CacheRepository $cache,
        private readonly PluginManifestLoader $loader,
    ) {}

    /**
     * @return Collection<int, PluginManifest>
     */
    public function all(): Collection
    {
        $cacheKey = config('prisma-plugins.cache.key');
        $ttl = (int) config('prisma-plugins.cache.ttl', 300);

        if (! (bool) config('prisma-plugins.cache.enabled', true)) {
            return $this->discover();
        }

        // Defensive read: a stale/corrupt entry rebuilds instead of breaking
        // boot (the registry is read while the application boots plugins).
        $cached = $this->cache->get($cacheKey);

        if ($cached instanceof Collection) {
            return $cached;
        }

        $plugins = $this->discover();
        $this->cache->put($cacheKey, $plugins, $ttl);

        return $plugins;
    }

    public function find(string $slug): ?PluginManifest
    {
        return $this->all()->first(fn (PluginManifest $manifest): bool => $manifest->slug === $slug);
    }

    public function has(string $slug): bool
    {
        return $this->find($slug) !== null;
    }

    public function refresh(): void
    {
        $this->cache->forget(config('prisma-plugins.cache.key'));
    }

    /**
     * @return Collection<int, PluginManifest>
     */
    private function discover(): Collection
    {
        $basePath = config('prisma-plugins.base_path', base_path('plugins'));
        $manifestFilename = config('prisma-plugins.manifest_filename', 'plugin.json');
        $allowedCapabilities = config('prisma-plugins.capabilities', []);

        if (! $this->files->isDirectory($basePath)) {
            return collect();
        }

        return collect($this->files->directories($basePath))
            ->map(fn (string $pluginPath): string => $pluginPath.DIRECTORY_SEPARATOR.$manifestFilename)
            ->filter(fn (string $manifestPath): bool => $this->files->exists($manifestPath))
            ->map(fn (string $manifestPath): ?PluginManifest => $this->loadForDiscovery($manifestPath, $allowedCapabilities))
            ->filter(fn (?PluginManifest $manifest): bool => $manifest instanceof PluginManifest)
            ->sortBy('slug')
            ->values();
    }

    /**
     * @param  array<int, string>  $allowedCapabilities
     */
    private function loadForDiscovery(string $manifestPath, array $allowedCapabilities): ?PluginManifest
    {
        try {
            return $this->loader->load($manifestPath, $allowedCapabilities);
        } catch (InvalidPluginManifestException) {
            return null;
        }
    }
}
