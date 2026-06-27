<?php

namespace Plugins\HelloWorld\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Contracts\HookRegistryContract;

/**
 * Example plugin provider. It only registers a harmless hook to demonstrate the
 * plugin boot lifecycle — it touches no core, module, or theme files.
 */
class HelloWorldServiceProvider extends ServiceProvider
{
    public function boot(HookRegistryContract $hooks): void
    {
        $hooks->add('storefront.footer', self::class.'@renderBadge', 50);
    }

    public function renderBadge(): string
    {
        return 'Powered by the Hello World plugin.';
    }
}
