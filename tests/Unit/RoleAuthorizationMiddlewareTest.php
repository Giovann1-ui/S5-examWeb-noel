<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Middleware\AuthorizeAdminMiddleware;
use App\Middleware\AuthorizeStaffMiddleware;
use App\Middleware\RoleAuthorizationMiddleware;
use flight\Engine;
use flight\Session;
use PHPUnit\Framework\TestCase;

class RoleAuthorizationMiddlewareTest extends TestCase
{
    public function testMissingSessionUserGetsUnauthorized(): void
    {
        $middleware = $this->createMiddleware(AuthorizeStaffMiddleware::class, null, 401);

        $middleware->before([]);
    }

    public function testUserRoleCannotAccessStaffRoutes(): void
    {
        $middleware = $this->createMiddleware(
            AuthorizeStaffMiddleware::class,
            ['role' => 'UTILISATEUR'],
            403
        );

        $middleware->before([]);
    }

    public function testAdministratorCanAccessAdminRoutes(): void
    {
        $middleware = $this->createMiddleware(
            AuthorizeAdminMiddleware::class,
            ['role' => 'ADMIN'],
            null
        );

        $middleware->before([]);
    }

    public function testManagerCanAccessStaffRoutes(): void
    {
        $middleware = $this->createMiddleware(
            AuthorizeStaffMiddleware::class,
            ['role' => 'GESTIONNAIRE'],
            null
        );

        $middleware->before([]);
    }

    public function testManagerCannotAccessAdminRoutes(): void
    {
        $middleware = $this->createMiddleware(
            AuthorizeAdminMiddleware::class,
            ['role' => 'GESTIONNAIRE'],
            403
        );

        $middleware->before([]);
    }

    /**
     * @param class-string<RoleAuthorizationMiddleware> $middlewareClass
     * @param mixed $sessionUser
     */
    private function createMiddleware(
        string $middlewareClass,
        $sessionUser,
        ?int $expectedStatus
    ): RoleAuthorizationMiddleware
    {
        $session = $this->getMockBuilder(Session::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get'])
            ->getMock();
        $session->method('get')->with('auth_user')->willReturn($sessionUser);

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['halt'])
            ->getMock();
        if ($expectedStatus === null) {
            $app->expects($this->never())->method('halt');
        } else {
            $app->expects($this->once())
                ->method('halt')
                ->with($expectedStatus, $expectedStatus === 401 ? 'Authentification requise.' : 'Accès interdit.');
        }

        return new $middlewareClass($app, $session);
    }
}
