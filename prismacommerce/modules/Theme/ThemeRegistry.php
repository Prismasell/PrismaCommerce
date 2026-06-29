<?php

namespace Modules\Theme;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Modules\Theme\Contracts\ThemeRegistryContract;
use Modules\Theme\Data\ThemeManifest;
use Modules\Theme\Exceptions\InvalidThemeManifestException;

class ThemeRegistry implements ThemeRegistryContract
{
    public function __construct(
        private readonly Filesystem $files,
        private readonly CacheRepository $cache,
        private readonly ThemeManifestLoader $loader,
    ) {}

    /**
     * @return Collection<int, ThemeManifest>
     */
    public function all(): Collection
    {
        $cacheKey = config('prisma-themes.cache.key');
        $ttl = (int) config('prisma-themes.cache.ttl', 300);

        if (! (bool) config('prisma-themes.cache.enabled', true)) {
            return $this->discover();
        }

        $cached = $this->cache->get($cacheKey);

        if ($cached instanceof Collection) {
            return $cached;
        }

        $themes = $this->discover();
        $this->cache->put($cacheKey, $themes, $ttl);

        return $themes;
    }

    public function find(string $slug): ?ThemeManifest
    {
        return $this->all()->first(fn (ThemeManifest $manifest): bool => $manifest->slug === $slug);
    }

    public function has(string $slug): bool
    {
        return $this->find($slug) !== null;
    }

    public function refresh(): void
    {
        $this->cache->forget(config('prisma-themes.cache.key'));
    }

    /**
     * @return Collection<int, ThemeManifest>
     */
    private function discover(): Collection
    {
        $basePath = config('prisma-themes.base_path', base_path('themes'));
        $manifestFilename = config('prisma-themes.manifest_filename', 'theme.json');
        $allowedCapabilities = config('prisma-themes.capabilities', []);

        if (! $this->files->isDirectory($basePath)) {
            return collect();
        }

        return collect($this->files->directories($basePath))
            ->map(fn (string $themePath): string => $themePath.DIRECTORY_SEPARATOR.$manifestFilename)
            ->filter(fn (string $manifestPath): bool => $this->files->exists($manifestPath))
            ->map(fn (string $manifestPath): ?ThemeManifest => $this->loadForDiscovery($manifestPath, $allowedCapabilities))
            ->filter(fn (?ThemeManifest $manifest): bool => $manifest instanceof ThemeManifest)
            ->sortBy('slug')
            ->values();
    }

    /**
     * @param  array<int, string>  $allowedCapabilities
     */
    private function loadForDiscovery(string $manifestPath, array $allowedCapabilities): ?ThemeManifest
    {
        try {
            return $this->loader->load($manifestPath, $allowedCapabilities);
        } catch (InvalidThemeManifestException) {
            return null;
        }
    }
}
