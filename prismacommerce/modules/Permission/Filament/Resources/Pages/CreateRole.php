<?php

namespace Modules\Permission\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Permission\Filament\Resources\RoleResource;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;
}
