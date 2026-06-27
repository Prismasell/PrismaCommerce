<?php

namespace Modules\Plugin\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Modules\Plugin\Contracts\PluginRegistryContract;
use Modules\Plugin\Data\PluginManifest;
use Modules\Plugin\PluginManager;
use UnitEnum;

class Plugins extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-puzzle-piece';

    protected string $view = 'prisma-plugin::filament.pages.plugins';

    protected static ?string $title = 'Plugins';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return 'Extensions';
    }

    public static function getNavigationLabel(): string
    {
        return 'Plugins';
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('plugins.view');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $manager = app(PluginManager::class);

        $plugins = app(PluginRegistryContract::class)->all()
            ->map(fn (PluginManifest $plugin): array => [
                'name' => $plugin->name,
                'slug' => $plugin->slug,
                'version' => $plugin->version,
                'status' => $plugin->status->value,
                'trust' => $plugin->trustLevel->value,
                'capabilities' => implode(', ', $plugin->capabilities) ?: '—',
                'state' => $manager->diagnosticFor($plugin->slug)?->state->value ?? 'unknown',
            ])
            ->all();

        return ['plugins' => $plugins];
    }
}
