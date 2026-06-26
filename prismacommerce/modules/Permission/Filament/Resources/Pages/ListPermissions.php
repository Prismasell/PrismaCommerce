<?php

namespace Modules\Permission\Filament\Resources\Pages;

use Filament\Resources\Pages\ListRecords;
use Modules\Permission\Filament\Resources\PermissionResource;

class ListPermissions extends ListRecords
{
    protected static string $resource = PermissionResource::class;
}
