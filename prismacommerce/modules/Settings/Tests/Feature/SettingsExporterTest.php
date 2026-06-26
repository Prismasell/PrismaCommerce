<?php

namespace Modules\Settings\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Settings\Contracts\SettingsExporterContract;
use Modules\Settings\Contracts\SettingsRepositoryContract;
use Modules\Settings\Support\SecretGuard;
use Tests\TestCase;

class SettingsExporterTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_includes_values_and_version_metadata(): void
    {
        app(SettingsRepositoryContract::class)->set('general.site_name', 'Exported Store');

        $export = app(SettingsExporterContract::class)->export();

        $this->assertArrayHasKey('general.site_name', $export);
        $this->assertSame('Exported Store', $export['general.site_name']['value']);
        $this->assertSame('1.0.0', $export['general.site_name']['version']);
        $this->assertArrayHasKey('public', $export['general.site_name']);
    }

    public function test_export_never_contains_secret_like_keys(): void
    {
        $export = app(SettingsExporterContract::class)->export();

        foreach (array_keys($export) as $key) {
            $this->assertFalse(
                SecretGuard::isSecretLikeKey($key),
                "Export unexpectedly contains a secret-like key [{$key}].",
            );
        }
    }
}
