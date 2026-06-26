<?php

/*
|--------------------------------------------------------------------------
| Admin API Token Abilities (Scopes) Foundation
|--------------------------------------------------------------------------
|
| Sanctum token abilities available to admin/integration tokens. This is the
| foundation scope catalogue; the actual admin API endpoints that enforce these
| abilities arrive in M1A-08. No customer/storefront token scopes are defined.
|
*/

return [
    'abilities' => [
        'admin:read' => 'Read access to admin APIs.',
        'admin:write' => 'Write access to admin APIs.',
        'users:read' => 'Read admin users.',
        'users:write' => 'Create or modify admin users.',
        'roles:read' => 'Read roles and permissions.',
        'roles:write' => 'Create or modify roles and permissions.',
    ],
];
