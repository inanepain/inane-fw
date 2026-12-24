<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Inane\Acl\Acl;
use Inane\Config\Config;
use Inane\Routing\Route;
use Knot\Web\MainController;
use Knot\Web\UserController;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Covers the web access control configuration.
 */
final class AclConfigTest extends TestCase {
    /**
     * Each role reaches its own routes and those it inherits.
     *
     * @throws \Throwable
     */
    public function testAccessMatrix(): void {
        $acl = $this->acl();
        $open = ['home', 'view', 'session', 'info', 'new', 'login', 'logout'];
        $protected = ['view.item', 'widgets', 'profile'];
        $adminOnly = ['download', 'download-qsp'];

        foreach ($open as $route)
            foreach (['guest', 'user', 'admin'] as $role) self::assertTrue($acl->isAllowed($role, $route, 'access'), "$role: $route");

        foreach ($protected as $route) {
            self::assertFalse($acl->isAllowed('guest', $route, 'access'), "guest: $route");
            self::assertTrue($acl->isAllowed('user', $route, 'access'), "user: $route");
            self::assertTrue($acl->isAllowed('admin', $route, 'access'), "admin: $route");
        }

        foreach ($adminOnly as $route) {
            self::assertFalse($acl->isAllowed('guest', $route, 'access'), "guest: $route");
            self::assertFalse($acl->isAllowed('user', $route, 'access'), "user: $route");
            self::assertTrue($acl->isAllowed('admin', $route, 'access'), "admin: $route");
        }
    }

    /**
     * A controller route missing from the list would be denied to everyone.
     *
     * @throws \Throwable
     */
    public function testEveryRouteIsRegistered(): void {
        $acl = $this->acl();
        foreach ([MainController::class, UserController::class] as $controller)
            foreach (new ReflectionClass($controller)->getMethods() as $method)
                foreach ($method->getAttributes(Route::class) as $attribute) {
                    $name = $attribute->newInstance()->getName();
                    self::assertTrue($acl->hasResource($name), $name);
                }
    }

    /**
     * Builds the list the way the web application does.
     *
     * @return Acl
     *
     * @throws \Throwable
     */
    private function acl(): Acl {
        $config = new Config(require dirname(__DIR__, 2) . '/config/autoload/app.acl.global.php');

        return Acl::fromArray($config->acl->toArray());
    }
}
