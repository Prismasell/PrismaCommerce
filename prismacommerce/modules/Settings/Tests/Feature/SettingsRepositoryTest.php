<?php

namespace Modules\Settings\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Settings\Exceptions\SettingValueException;
use Modules\Settings\Models\Setting;
use Tests\TestCase;

class SettingsRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private function settings(): SettingsRepositoryContract
    {
        return app(SettingsRepositoryContract::class);
    }

    public function test_returns_registered_defaults_when_unset(): void
    {
        $this->assertSame('Prisma Commerce', $this->settings()->get('general.site_name'));
        $this->assertSame('USD', $this->settings()->get('general.default_currency'));
    }

    public function test_set_then_get_round_trips_and_persists(): void
    {
        $this->settings()->set('general.site_name', 'My Store');

        $this->assertSame('My Store', $this->settings()->get('general.site_name'));
        $this->assertDatabaseHas('settings', ['key' => 'general.site_name']);
    }

    public function test_currency_value_is_validated_and_normalised(): void
    {
        $this->settings()->set('general.default_currency', 'eur');
        $this->assertSame('EUR', $this->settings()->get('general.default_currency'));

        $this->expectException(SettingValueException::class);
        $this->settings()->set('general.default_currency', 'XYZ');
    }

    public function test_unknown_keys_are_rejected(): void
    {
        $this->expectException(SettingValueException::class);
        $this->settings()->set('general.unknown', 'x');
    }

    public function test_secret_like_values_are_rejected(): void
    {
        $this->expectException(SettingValueException::class);
        $this->settings()->set('general.site_name', 'sk_live_0123456789abcdef0123');
    }

    public function test_public_returns_only_public_settings(): void
    {
        $public = $this->settings()->public();

        $this->assertArrayHasKey('general.site_name', $public);
        $this->assertArrayNotHasKey('general.mail_from_name', $public);
    }

    public function test_writes_invalidate_the_cache(): void
    {
        $this->assertSame('Prisma Commerce', $this->settings()->get('general.site_name'));

        // Mutate the stored row directly, then a normal write elsewhere should
        // refresh the cached map.
        $this->settings()->set('general.default_locale', 'fr');
        $this->assertSame('fr', $this->settings()->get('general.default_locale'));

        Setting::query()->where('key', 'general.default_locale')->update([
            'value' => json_encode('de'),
        ]);
        // Cache still warm -> old value.
        $this->assertSame('fr', $this->settings()->get('general.default_locale'));

        // A write forgets the cache -> subsequent read reflects DB.
        $this->settings()->set('general.site_name', 'Trigger');
        $this->assertSame('de', $this->settings()->get('general.default_locale'));
    }
}
