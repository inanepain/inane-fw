<?php

declare(strict_types=1);

namespace Knot\Tests\Db;

use Inane\Db\Adapter\Adapter;
use Knot\Db\Entity\User;
use Knot\Db\Entity\UserRole;
use Knot\Db\Table\UsersTable;
use PHPUnit\Framework\TestCase;
use ValueError;

/**
 * UserRoleTest
 */
final class UserRoleTest extends TestCase {
    /**
     * Creates an in-memory users table.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        UsersTable::$db = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:']);
        UsersTable::$db->getDriver()->exec(
            file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/users.sql'),
        );
    }

    /**
     * A new user has the user role.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testDefaultRole(): void {
        $user = new User();

        self::assertSame(UserRole::User, $user->role);
        self::assertFalse($user->isAdmin);
    }

    /**
     * Admin access follows the role, not the groups.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testAdminFollowsRole(): void {
        self::assertFalse(new User(['groups' => ['admin']])->isAdmin);
        self::assertTrue(new User(['role' => 'admin'])->isAdmin);
        self::assertTrue(new User(['role' => UserRole::Admin])->isAdmin);
    }

    /**
     * An unknown role is rejected.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnknownRole(): void {
        $this->expectException(ValueError::class);

        $user = new User();
        $user->role = 'owner';
    }

    /**
     * The role survives insert, fetch and update.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testPersistence(): void {
        $table = new UsersTable();
        $table->insert(new User(['id' => 1, 'username' => 'a', 'name' => 'A', 'email' => 'a@b', 'role' => UserRole::Admin]));

        $user = $table->fetch(1);
        self::assertSame(UserRole::Admin, $user->role);

        $user->role = UserRole::User;
        $table->update($user);

        self::assertSame(UserRole::User, $table->fetch(1)->role);
    }
}
