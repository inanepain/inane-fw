<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Inane\Db\Adapter\Adapter;
use Knot\Db\Table\UsersTable;
use Knot\Session\Authenticator;
use PHPUnit\Framework\TestCase;

/**
 * Covers password verification.
 */
final class AuthenticatorTest extends TestCase {
    /**
     * Creates an in-memory users table with a plain text and a hashed password.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        UsersTable::$db = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:']);
        UsersTable::$db->getDriver()->exec(<<<'SQL'
            CREATE TABLE users (
                id integer PRIMARY KEY AUTOINCREMENT,
                iddepartment integer NOT NULL DEFAULT(1),
                username text NOT NULL,
                password text NOT NULL,
                token text DEFAULT NULL,
                name text NOT NULL,
                email text NOT NULL,
                online int NOT NULL DEFAULT(0),
                role text NOT NULL DEFAULT('user'),
                groups json NOT NULL DEFAULT('["users"]'),
                rank integer NOT NULL DEFAULT(5)
            )
            SQL);
        $hash = password_hash('secret', PASSWORD_DEFAULT);
        UsersTable::$db->getDriver()->exec("INSERT INTO users (username, password, name, email) VALUES ('plain', 'secret', 'Plain', 'p@example.com'), ('hashed', '$hash', 'Hashed', 'h@example.com')");
    }

    /**
     * A matching plain text password is replaced by its hash.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testPlainTextUpgrade(): void {
        $users = new UsersTable();

        self::assertSame('Plain', new Authenticator($users)->authenticate('plain', 'secret')?->name);
        self::assertTrue(password_verify('secret', $users->fetch(1)->password));
        self::assertSame('Plain', new Authenticator($users)->authenticate('plain', 'secret')?->name);
    }

    /**
     * A hashed password is verified and kept.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testHashed(): void {
        $users = new UsersTable();
        $hash = $users->fetch(2)->password;

        self::assertSame('Hashed', new Authenticator($users)->authenticate('hashed', 'secret')?->name);
        self::assertSame($hash, $users->fetch(2)->password);
    }

    /**
     * Wrong credentials are refused and nothing is changed.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testRefused(): void {
        $users = new UsersTable();
        $authenticator = new Authenticator($users);

        self::assertNull($authenticator->authenticate('plain', 'wrong'));
        self::assertNull($authenticator->authenticate('hashed', 'wrong'));
        // The stored hash itself is not a password.
        self::assertNull($authenticator->authenticate('hashed', $users->fetch(2)->password));
        self::assertNull($authenticator->authenticate('nobody', 'secret'));
        self::assertNull($authenticator->authenticate('plain', ''));
        self::assertSame('secret', $users->fetch(1)->password);
    }
}
