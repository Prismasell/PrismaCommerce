<?php

namespace Modules\Theme\Filament\Pages;

use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Modules\Theme\Contracts\ThemeRegistryContract;
use Modules\Theme\Data\ThemeManifest;
use Modules\Theme\Exceptions\CannotActivateThemeException;
use Modules\Theme\ThemeManager;
use UnitEnum;

class Themes extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paint-brush';

    protected string $view = 'prisma-theme::filament.pages.themes';

    protected static ?string $title = 'Themes';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return 'Appearance';
    }

    public static function getNavigationLabel(): string
    {
        return 'Themes';
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->can('themes.view');
    }

    public function activate(string $slug): void
    {
        abort_unless((bool) auth()->user()?->can('themes.manage'), 403);

        try {
            $theme = app(ThemeManager::class)->activate($slug);
            Notification::make()->title("Activated theme: {$theme->name}")->success()->send();
        } catch (CannotActivateThemeException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();
        }
    }

    public function preview(string $slug): void
    {
        abort_unless((bool) auth()->user()?->can('themes.view'), 403);

        try {
            $theme = app(ThemeManager::class)->preview($slug);
            Notification::make()
                ->title("Previewing {$theme->name}")
                ->body('Preview only — the active theme was not changed.')
                ->info()
                ->send();
        } catch (CannotActivateThemeException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $manager = app(ThemeManager::class);
        $activeSlug = $manager->activeSlug();

        $themes = app(ThemeRegistryContract::class)->all()
            ->map(fn (ThemeManifest $theme): array => [
                'name' => $theme->name,
                'slug' => $theme->slug,
                'version' => $theme->version,
                'status' => $theme->status->value,
                'trust' => $theme->trustLevel->value,
                'supports' => implode(', ', $theme->supports) ?: '—',
                'active' => $theme->slug === $activeSlug,
                'activatable' => $theme->status->isActivatable(),
            ])
            ->all();

        return ['themes' => $themes, 'activeSlug' => $activeSlug];
    }
}
