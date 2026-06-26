<?php

use App\Prisma\Modules\Providers\ModuleRegistryServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    ModuleRegistryServiceProvider::class,
];
