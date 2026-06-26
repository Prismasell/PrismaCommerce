<?php

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use App\Prisma\Modules\Exceptions\ModuleDependencyException;

beforeEach(function (): void {
    config()->set('prisma-modules.cache.enabled', false);
});

it('orders modules dependency-first regardless of slug order', function (): void {
    config()->set('prisma-modules.base_path', base_path('tests/Fixtures/ordering'));

    $ordered = app(ModuleRegistryContract::class)->ordered()->pluck('slug')->all();

    // Alphabetical would be alpha, beta, gamma. Dependency order must place
    // gamma (depends on alpha) before beta (depends on gamma).
    expect($ordered)->toBe(['alpha', 'gamma', 'beta']);
});

it('throws when modules declare a circular dependency', function (): void {
    config()->set('prisma-modules.base_path', base_path('tests/Fixtures/cycle'));

    app(ModuleRegistryContract::class)->ordered();
})->throws(ModuleDependencyException::class, 'Circular module dependency detected');

it('throws when a module depends on a module that is not registered', function (): void {
    config()->set('prisma-modules.base_path', base_path('tests/Fixtures/missing-dependency'));

    app(ModuleRegistryContract::class)->ordered();
})->throws(ModuleDependencyException::class, 'depends on [ghost]');
