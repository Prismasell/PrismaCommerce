<?php

namespace Modules\Settings\Tests\Unit;

use App\Prisma\Modules\ModuleManifestLoader;
use Tests\TestCase;

class SettingsModuleManifestTest extends TestCase
{
    public function test_settings_module_manifest_is_valid(): void
    {
        $manifest = app(ModuleManifestLoader::class)->load(
            base_path('modules/Settings/module.json'),
            config('prisma-modules.layers'),
        );

        $this->assertSame('Settings', $manifest->name);
        $this->assertSame('settings', $manifest->slug);
        $this->assertSame('core', $manifest->layer);
        $this->assertSame(['core', 'permission', 'api'], $manifest->dependencies);
        $this->assertContains('settings.manage', $manifest->permissions);
    }
}
