<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Inane\Db\Adapter\Adapter;
use Knot\Database\Migrations\NullableUserTokenMigration;
use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use Knot\Session\OtpAttemptLimiter;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/source/database/inane-fw/migrations/NullableUserTokenMigration.php';

/**
 * Covers nullable token storage and persistent OTP attempt limiting.
 */
final class TokenStorageTest extends TestCase {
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
     * A new user can be inserted without an OTP token.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testDefaultUserCanBeInsertedWithoutToken(): void {
        $user = new User(['username' => 'new-user', 'password' => 'hash', 'name' => 'New User', 'email' => 'new@example.com']);

        self::assertNull($user->token);
        self::assertInstanceOf(User::class, (new UsersTable())->insert($user));
        self::assertNull((new UsersTable())->fetch(1)->token);
    }

    /**
     * Token enrolment and password rehashes update only their intended columns.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testConditionalUpdatesDoNotOverwriteEachOther(): void {
        $users = new UsersTable();
        $users->insert(new User(['username' => 'user', 'password' => 'old-hash', 'name' => 'User', 'email' => 'user@example.com']));

        self::assertTrue($users->enrolTokenIfEmpty(id: 1, token: 'NEWSECRET23456789'));
        self::assertFalse($users->enrolTokenIfEmpty(id: 1, token: 'OTHERSECRET234567'));
        self::assertTrue($users->updatePasswordIfUnchanged(id: 1, expectedPassword: 'old-hash', password: 'new-hash'));
        self::assertFalse($users->updatePasswordIfUnchanged(id: 1, expectedPassword: 'old-hash', password: 'racing-hash'));

        $users->insert(new User(['username' => 'empty-token', 'password' => 'old-hash', 'token' => '', 'name' => 'Empty', 'email' => 'empty@example.com']));
        self::assertTrue($users->enrolTokenIfEmpty(id: 2, token: 'EMPTYTOKEN234567'));

        $savedUser = $users->fetch(1);
        self::assertSame('NEWSECRET23456789', $savedUser->token);
        self::assertSame('new-hash', $savedUser->password);
        self::assertSame('EMPTYTOKEN234567', $users->fetch(2)->token);
    }

    /**
     * The migration preserves users, user indexes, triggers and foreign keys for both prior schemas.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testMigrationPreservesBothPreviousSchemas(): void {
        foreach ([false, true] as $hasPublicDefault) {
            $database = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:'])->getDriver();
            $freshSchema = file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/users.sql');
            $tokenColumn = $hasPublicDefault
                ? "token        TEXT DEFAULT 'ACMBMBDI77UJJ7CLNYIE62GRMORS52PN' NOT NULL,"
                : 'token        TEXT NOT NULL,';
            $legacySchema = preg_replace('/^\s*token\s+TEXT[^\n]*$/m', $tokenColumn, $freshSchema, 1);
            self::assertIsString($legacySchema);
            $database->exec($legacySchema);
            $database->exec('PRAGMA foreign_keys = ON');
            $database->exec('CREATE TABLE user_audit (user_id INTEGER NOT NULL, changed_name TEXT NOT NULL)');
            $database->exec('CREATE TABLE user_notes (id INTEGER PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users(id))');
            $database->exec('CREATE INDEX users_name_idx ON users (name)');
            $database->exec('CREATE TRIGGER users_name_audit AFTER UPDATE OF name ON users BEGIN INSERT INTO user_audit (user_id, changed_name) VALUES (NEW.id, NEW.name); END');
            $database->exec("INSERT INTO users (id, username, password, token, name, email) VALUES (1, 'kept', 'hash', 'CUSTOMSECRET234567', 'Kept', 'kept@example.com')");
            if ($hasPublicDefault) {
                $database->exec("INSERT INTO users (id, username, password, name, email) VALUES (2, 'default-token', 'hash', 'Default', 'default@example.com')");
            } else {
                $database->exec("INSERT INTO users (id, username, password, token, name, email) VALUES (2, 'non-default-token', 'hash', 'SECONDSECRET234567', 'Second', 'second@example.com')");
            }
            $database->exec("INSERT INTO users (id, username, password, token, name, email) VALUES (99, 'deleted', 'hash', 'DELETEDSECRET234567', 'Deleted', 'deleted@example.com')");
            $database->exec('DELETE FROM users WHERE id = 99');
            $database->exec('INSERT INTO user_notes (id, user_id) VALUES (1, 1)');

            NullableUserTokenMigration::migrate($database);
            NullableUserTokenMigration::migrate($database);

            $user = $database->query('SELECT id, username, token FROM users WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
            self::assertSame(['id' => 1, 'username' => 'kept', 'token' => 'CUSTOMSECRET234567'], $user);
            $secondToken = $database->query('SELECT token FROM users WHERE id = 2')->fetchColumn();
            self::assertSame($hasPublicDefault ? 'ACMBMBDI77UJJ7CLNYIE62GRMORS52PN' : 'SECONDSECRET234567', $secondToken);
            self::assertSame(0, (int) $database->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC)[4]['notnull']);
            self::assertSame(1, (int) $database->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'index' AND name = 'users_name_idx'")->fetchColumn());
            self::assertSame(1, (int) $database->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'trigger' AND name = 'users_name_audit'")->fetchColumn());
            self::assertSame('users', $database->query('PRAGMA foreign_key_list(user_notes)')->fetch(PDO::FETCH_ASSOC)['table']);
            self::assertSame(1, (int) $database->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'otp_attempts'")->fetchColumn());

            $database->exec("UPDATE users SET name = 'Changed' WHERE id = 1");
            self::assertSame('Changed', $database->query('SELECT changed_name FROM user_audit')->fetchColumn());
            self::assertSame(1, (int) $database->query('PRAGMA foreign_keys')->fetchColumn());
            self::assertSame([], $database->query('PRAGMA foreign_key_check')->fetchAll(PDO::FETCH_ASSOC));
            try {
                $database->exec('INSERT INTO user_notes (id, user_id) VALUES (2, 999)');
                self::fail('The existing foreign-key relationship was not enforced after migration.');
            } catch (PDOException) {
                self::assertTrue(true);
            }
            $database->exec("INSERT INTO users (username, password, token, name, email) VALUES ('after-migration', 'hash', NULL, 'After', 'after@example.com')");
            self::assertSame(100, (int) $database->query('SELECT last_insert_rowid()')->fetchColumn());
        }
    }

    /**
     * OTP failures lock one user across limiter instances until the lock expires.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testOtpFailuresLockAndExpirePerUser(): void {
        $database = UsersTable::$db->getDriver();
        $database->exec(file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/otp_attempts.sql'));
        $users = new UsersTable();
        $users->insert(new User(['username' => 'one', 'password' => 'hash', 'name' => 'One', 'email' => 'one@example.com']));
        $users->insert(new User(['username' => 'two', 'password' => 'hash', 'name' => 'Two', 'email' => 'two@example.com']));
        $limiter = new OtpAttemptLimiter(UsersTable::$db);

        foreach (range(1, 4) as $_) $limiter->recordFailure(1, 1000);
        self::assertFalse((new OtpAttemptLimiter(UsersTable::$db))->isLocked(1, 1000));
        $limiter->recordFailure(1, 1000);
        self::assertTrue((new OtpAttemptLimiter(UsersTable::$db))->isLocked(1, 1000));
        self::assertFalse($limiter->isLocked(2, 1000));
        self::assertTrue($limiter->isLocked(1, 1899));
        self::assertFalse($limiter->isLocked(1, 1900));

        foreach (range(1, 4) as $_) $limiter->recordFailure(1, 1900);
        self::assertFalse($limiter->isLocked(1, 1900));
        $limiter->recordSuccess(1);
        self::assertSame(0, (int) $database->query('SELECT COUNT(*) FROM otp_attempts')->fetchColumn());
    }

    /**
     * A malformed database schema causes the limiter operation to fail closed.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testUnavailableLimiterDoesNotAllowOtpAttempts(): void {
        $this->expectException(PDOException::class);

        (new OtpAttemptLimiter(UsersTable::$db))->isLocked(1, 1000);
    }
}
