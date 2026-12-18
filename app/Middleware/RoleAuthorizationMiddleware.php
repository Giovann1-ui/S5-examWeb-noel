<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;
use flight\Session;

abstract class RoleAuthorizationMiddleware
{
    /** @var Engine */
    private $app;

    /** @var Session */
    private $session;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app, Session $session)
    {
        $this->app = $app;
        $this->session = $session;
    }

    /**
     * @param array<string,mixed> $params
     */
    public function before(array $params): void
    {
        $user = $this->session->get('auth_user');
        if (!is_array($user) || !isset($user['role']) || !is_string($user['role'])) {
            $this->app->halt(401, 'Authentification requise.');
            return;
        }

        $role = strtoupper(trim($user['role']));
        if (!in_array($role, $this->allowedRoles(), true)) {
            $this->app->halt(403, 'Accès interdit.');
        }
    }

    /**
     * @return string[]
     */
    abstract protected function allowedRoles(): array;
}
