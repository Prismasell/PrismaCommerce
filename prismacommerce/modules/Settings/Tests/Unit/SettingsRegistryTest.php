<?php

namespace Modules\Settings\Tests\Unit;

use Modules\Settings\Data\SettingDefinition;
use Modules\Settings\Exceptions\SettingDefinitionException;
use Modules\Settings\Services\SettingsRegistry;
use Tests\TestCase;

class SettingsRegistryTest extends TestCase
{
    private function definition(string $key, string $type = 'string', bool $public = false): SettingDefinition
    {
        return new SettingDefinition(key: $key, group: 'general', type: $type, public: $public);
    }

    public function test_registers_and_resolves_definitions(): void
    {
        $registry = new SettingsRegistry;
        $registry->register($this->definition('general.site_name', public: true));
        $registry->register($this->definition('general.admin_email'));

        $this->assertTrue($registry->has('general.site_name'));
        $this->assertCount(2, $registry->all());
        $this->assertCount(2, $registry->forGroup('general'));
        $this->assertSame(['general.site_name'], array_keys($registry->publicDefinitions()));
    }

    public function test_rejects_duplicate_keys(): void
    {
        $registry = new SettingsRegistry;
        $registry->register($this->definition('general.site_name'));

        $this->expectException(SettingDefinitionException::class);
        $registry->register($this->definition('general.site_name'));
    }

    public function test_rejects_unknown_types(): void
    {
        $registry = new SettingsRegistry;

        $this->expectException(SettingDefinitionException::class);
        $registry->register($this->definition('general.weird', type: 'unicorn'));
    }

    public function test_rejects_secret_like_keys(): void
    {
        $registry = new SettingsRegistry;

        $this->expectException(SettingDefinitionException::class);
        $registry->register($this->definition('general.stripe_api_key'));
    }
}
