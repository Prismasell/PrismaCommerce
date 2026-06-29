<?php

namespace Modules\Theme;

use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Theme\Contracts\ThemeRegistryContract;
use Modules\Theme\Data\ThemeManifest;
use Modules\Theme\Exceptions\CannotActivateThemeException;
use Modules\Theme\Services\CompatibilityChecker;

/**
 * Owns the active storefront theme. The active theme slug is persisted as a
 * setting. Previewing a theme validates it but never changes the active theme,
 * and resolving the active theme falls back to the default when the stored theme
 * is missing, disabled, or incompatible (broken themes fail safely).
 */
class ThemeManager
{
    public function __construct(
        private readonly ThemeRegistryContract $registry,
        private readonly CompatibilityChecker $compatibility,
        private readonly SettingsRepositoryContract $settings,
    ) {}

    public function activeSlug(): string
    {
        return (string) $this->settings->get($this->settingKey(), $this->defaultSlug());
    }

    public function activeTheme(): ?ThemeManifest
    {
        return $this->resolveActiveTheme();
    }

    /**
     * Persist the given theme as the active storefront theme.
     */
    public function activate(string $slug): ThemeManifest
    {
        $manifest = $this->assertActivatable($slug);

        $this->settings->set($this->settingKey(), $manifest->slug);

        return $manifest;
    }

    /**
     * Validate a theme for preview WITHOUT changing the active theme.
     */
    public function preview(string $slug): ThemeManifest
    {
        return $this->assertActivatable($slug);
    }

    /**
     * The theme that should render now: the active theme, or the default theme
     * as a safe fallback when the active theme is unusable.
     */
    public function resolveActiveTheme(): ?ThemeManifest
    {
        return $this->resolve($this->activeSlug())
            ?? $this->resolve($this->defaultSlug());
    }

    private function resolve(string $slug): ?ThemeManifest
    {
        $manifest = $this->registry->find($slug);

        if ($manifest === null
            || ! $manifest->status->isActivatable()
            || ! $this->compatibility->isCompatible($manifest)) {
            return null;
        }

        return $manifest;
    }

    private function assertActivatable(string $slug): ThemeManifest
    {
        $manifest = $this->registry->find($slug);

        if ($manifest === null) {
            throw CannotActivateThemeException::notFound($slug);
        }

        if (! $manifest->status->isActivatable()) {
            throw CannotActivateThemeException::disabled($slug);
        }

        if (! $this->compatibility->isCompatible($manifest)) {
            throw CannotActivateThemeException::incompatible($slug);
        }

        return $manifest;
    }

    private function settingKey(): string
    {
        return (string) config('prisma-themes.active_setting_key', 'theme.active');
    }

    private function defaultSlug(): string
    {
        return (string) config('prisma-themes.default_theme', 'default');
    }
}
