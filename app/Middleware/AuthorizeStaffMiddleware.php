<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthorizeStaffMiddleware extends RoleAuthorizationMiddleware
{
    /**
     * @return string[]
     */
    protected function allowedRoles(): array
    {
        return ['ADMIN', 'GESTIONNAIRE'];
    }
}
