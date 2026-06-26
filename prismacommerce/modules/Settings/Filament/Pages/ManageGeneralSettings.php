<?php

namespace Modules\Settings\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Settings\Exceptions\SettingValueException;
use UnitEnum;

class ManageGeneralSettings extends Page
{
    protected string $view = 'settings::filament.pages.manage-general-settings';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $title = 'General Settings';

    /**
     * @var array<string, mixed>
     */
    public ?array $data = [];

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return 'Settings';
    }

    public static function getNavigationLabel(): string
    {
        return 'General';
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('settings.manage') ?? false;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->form->fill($this->currentState());
    }

    public function form(Schema $schema): Schema
    {
        $fields = [];

        foreach (app(SettingsRegistryContract::class)->forGroup('general') as $key => $definition) {
            $fields[] = TextInput::make($this->fieldName($key))
                ->label(Str::headline(Str::afterLast($key, '.')))
                ->helperText($definition->description);
        }

        return $schema->components($fields)->statePath('data');
    }

    public function save(): void
    {
        $settings = app(SettingsRepositoryContract::class);

        try {
            foreach ($this->form->getState() as $name => $value) {
                $settings->set($this->settingKey($name), $value);
            }
        } catch (SettingValueException $exception) {
            Notification::make()
                ->danger()
                ->title('Could not save settings')
                ->body($exception->getMessage())
                ->send();

            return;
        }

        Notification::make()->success()->title('Settings saved')->send();
    }

    /**
     * @return array<string, mixed>
     */
    private function currentState(): array
    {
        $settings = app(SettingsRepositoryContract::class);
        $state = [];

        foreach (app(SettingsRegistryContract::class)->forGroup('general') as $key => $definition) {
            $state[$this->fieldName($key)] = $settings->get($key);
        }

        return $state;
    }

    private function fieldName(string $key): string
    {
        return str_replace('.', '__', $key);
    }

    private function settingKey(string $name): string
    {
        return str_replace('__', '.', $name);
    }
}
