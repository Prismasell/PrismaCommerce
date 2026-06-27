<?php

namespace Modules\Plugin;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Collection;
use Modules\Plugin\Contracts\PluginRegistryContract;
use Modules\Plugin\Data\PluginDiagnostic;
use Modules\Plugin\Data\PluginManifest;
use Modules\Plugin\Enums\PluginState;
use Modules\Plugin\Enums\PluginStatus;
use Modules\Plugin\Services\CompatibilityChecker;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Boots third-party plugins in isolation. Only active, compatible plugins whose
 * dependencies are satisfied are booted, in dependency order. Each plugin boots
 * inside a try/catch so a broken plugin is contained (logged and marked
 * `errored`) and can never crash the platform or other plugins.
 */
class PluginManager
{
    /**
     * @var array<string, PluginDiagnostic>
     */
    private array $diagnostics = [];

    public function __construct(
        private readonly PluginRegistryContract $registry,
        private readonly CompatibilityChecker $compatibility,
        private readonly Application $app,
        private readonly LoggerInterface $logger,
    ) {}

    public function boot(): void
    {
        $this->diagnostics = [];

        /** @var Collection<string, PluginManifest> $bySlug */
        $bySlug = $this->registry->all()->keyBy('slug');

        /** @var array<string, PluginManifest> $eligible */
        $eligible = [];

        foreach ($bySlug as $slug => $manifest) {
            $state = $this->preBootState($manifest, $bySlug);

            if ($state !== null) {
                $this->diagnostics[$slug] = new PluginDiagnostic($slug, $state);
            } else {
                $eligible[$slug] = $manifest;
            }
        }

        foreach ($this->bootOrder($eligible) as $manifest) {
            $this->bootPlugin($manifest);
        }
    }

    /**
     * @return array<string, PluginDiagnostic>
     */
    public function diagnostics(): array
    {
        return $this->diagnostics;
    }

    public function diagnosticFor(string $slug): ?PluginDiagnostic
    {
        return $this->diagnostics[$slug] ?? null;
    }

    /**
     * @param  Collection<string, PluginManifest>  $bySlug
     */
    private function preBootState(PluginManifest $manifest, Collection $bySlug): ?PluginState
    {
        if ($manifest->status === PluginStatus::Disabled) {
            return PluginState::Disabled;
        }

        if ($manifest->status === PluginStatus::Inactive) {
            return PluginState::Inactive;
        }

        if (! $this->compatibility->isCompatible($manifest)) {
            return PluginState::Incompatible;
        }

        foreach ($manifest->depends as $dependency) {
            $dependencyManifest = $bySlug->get($dependency);

            if ($dependencyManifest === null
                || $dependencyManifest->status !== PluginStatus::Active
                || ! $this->compatibility->isCompatible($dependencyManifest)) {
                return PluginState::MissingDependency;
            }
        }

        return null;
    }

    private function bootPlugin(PluginManifest $manifest): void
    {
        try {
            foreach ($manifest->providers as $provider) {
                if (class_exists($provider)) {
                    $this->app->register($provider);
                }
            }

            $this->diagnostics[$manifest->slug] = new PluginDiagnostic($manifest->slug, PluginState::Booted);
        } catch (Throwable $exception) {
            $this->logger->error("Plugin [{$manifest->slug}] failed to boot: {$exception->getMessage()}", [
                'plugin' => $manifest->slug,
                'exception' => $exception,
            ]);

            $this->diagnostics[$manifest->slug] = new PluginDiagnostic(
                $manifest->slug,
                PluginState::Errored,
                $exception->getMessage(),
            );
        }
    }

    /**
     * Topological order over the eligible plugins so declared dependencies boot
     * first. Dependencies outside the eligible set are ignored here (they were
     * already filtered to MissingDependency).
     *
     * @param  array<string, PluginManifest>  $eligible
     * @return array<int, PluginManifest>
     */
    private function bootOrder(array $eligible): array
    {
        $sorted = [];
        $visiting = [];

        $visit = function (PluginManifest $manifest) use (&$visit, &$sorted, &$visiting, $eligible): void {
            if (isset($sorted[$manifest->slug]) || isset($visiting[$manifest->slug])) {
                return;
            }

            $visiting[$manifest->slug] = true;

            foreach ($manifest->depends as $dependency) {
                if (isset($eligible[$dependency])) {
                    $visit($eligible[$dependency]);
                }
            }

            unset($visiting[$manifest->slug]);
            $sorted[$manifest->slug] = $manifest;
        };

        foreach ($eligible as $manifest) {
            $visit($manifest);
        }

        return array_values($sorted);
    }
}
