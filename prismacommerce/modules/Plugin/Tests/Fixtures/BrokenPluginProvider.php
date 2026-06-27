<?php

namespace Modules\Plugin\Tests\Fixtures;

use Illuminate\Support\ServiceProvider;
use RuntimeException;

class BrokenPluginProvider extends ServiceProvider
{
    public function register(): void
    {
        throw new RuntimeException('Broken plugin boom');
    }
}
