<?php

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use Modules\Admin\Contracts\NavigationRegistryContract;
use Modules\Admin\Services\AdminPanelRegistry;
use Modules\Admin\Services\NavigationRegistry;
use Modules\Core\Contracts\HealthCheckRegistryContract;
use Modules\Core\Contracts\VersionRegistryContract;
use Modules\Core\Services\HealthCheckRegistry;
use Modules\Core\Services\VersionRegistry;

it('boots the Core module before modules that depend on it', function (): void {
    $order = app(ModuleRegistryContract::class)->ordered()->pluck('slug')->all();

    expect($order)->toContain('core')
        ->and($order)->toContain('admin')
        ->and(array_search('core', $order, true))
        ->toBeLessThan(array_search('admin', $order, true));
});

it('resolves Core module foundation contracts from the booted container', function (): void {
    expect(app(VersionRegistryContract::class))->toBeInstanceOf(VersionRegistry::class)
        ->and(app(HealthCheckRegistryContract::class))->toBeInstanceOf(HealthCheckRegistry::class);
});

it('resolves Admin module foundation contracts from the booted container', function (): void {
    expect(app(NavigationRegistryContract::class))->toBeInstanceOf(NavigationRegistry::class)
        ->and(app(AdminPanelRegistry::class))->toBeInstanceOf(AdminPanelRegistry::class);
});
