<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthorizeAdminMiddleware extends RoleAuthorizationMiddleware
{
    /**
     * @return string[]
     */
    protected function allowedRoles(): array
    {
        return ['ADMIN'];
    }
}
