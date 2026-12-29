<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Inane\Auth\TwoFactor\OneTimePin;
use Inane\Db\Adapter\Adapter;
use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use Knot\Session\OtpAttemptLimiter;
use Knot\Session\OtpAuthenticator;
use PHPUnit\Framework\TestCase;

/**
 * Covers OTP verification against the stored user secret.
 */
final class OtpAuthenticatorTest extends TestCase {
    private UsersTable $users;
    private OtpAttemptLimiter $limiter;
    private OtpAuthenticator $authenticator;

    /**
     * Creates an in-memory SQLite authentication store.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        UsersTable::$db = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:']);
        $database = UsersTable::$db->getDriver();
        $database->exec(file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/users.sql'));
        $database->exec(file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/otp_attempts.sql'));
        $this->users = new UsersTable();
        $this->limiter = new OtpAttemptLimiter(UsersTable::$db);
        $this->authenticator = new OtpAuthenticator($this->users, $this->limiter);
    }

    /**
     * A current six-digit code authenticates and clears prior failures.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testValidCodeAuthenticatesAndClearsFailures(): void {
        $token = str_repeat('A', 32);
        $user = $this->createUser('valid', $token);
        $code = OneTimePin::fromTokenKey($token, $user->username)->getOTP();
        foreach (range(1, 4) as $_) $this->limiter->recordFailure((int) $user->id);

        self::assertSame($user->id, $this->authenticator->verify((int) $user->id, $code)?->id);
        self::assertSame(0, (int) UsersTable::$db->getDriver()->query('SELECT COUNT(*) FROM otp_attempts')->fetchColumn());
    }

    /**
     * A six-digit OTP beginning with zero remains a string through verification.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testLeadingZeroCodeIsAccepted(): void {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $token = '';
        $code = '';
        for ($index = 0; $index < 1024; $index++) {
            $candidate = str_repeat('A', 30)
                . $alphabet[intdiv($index, 32)]
                . $alphabet[$index % 32];
            $candidateCode = OneTimePin::fromTokenKey($candidate)->getOTP();
            if (str_starts_with($candidateCode, '0')) {
                $token = $candidate;
                $code = $candidateCode;
                break;
            }
        }
        self::assertSame(6, strlen($code));
        self::assertStringStartsWith('0', $code);
        $user = $this->createUser('leading-zero', $token);

        self::assertSame($user->id, $this->authenticator->verify((int) $user->id, $code)?->id);
    }

    /**
     * Invalid codes and malformed stored secrets fail closed and count as failures.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testInvalidCodeAndMalformedSecretFailClosed(): void {
        $invalid = $this->createUser('invalid', str_repeat('A', 32));
        self::assertNull($this->authenticator->verify((int) $invalid->id, '123456'));
        self::assertSame(1, (int) UsersTable::$db->getDriver()->query('SELECT failed_attempts FROM otp_attempts WHERE user_id = 1')->fetchColumn());

        $malformed = $this->createUser('short-secret', 'A');
        self::assertNull($this->authenticator->verify((int) $malformed->id, '000000'));
        self::assertSame(1, (int) UsersTable::$db->getDriver()->query('SELECT failed_attempts FROM otp_attempts WHERE user_id = 2')->fetchColumn());

        $invalidSecret = $this->createUser('invalid-secret', str_repeat('A', 15) . '0');
        self::assertNull($this->authenticator->verify((int) $invalidSecret->id, '000000'));
        self::assertSame(1, (int) UsersTable::$db->getDriver()->query('SELECT failed_attempts FROM otp_attempts WHERE user_id = 3')->fetchColumn());
    }

    /**
     * The existing public default remains a stored-token authentication secret.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testPublicDefaultTokenIsAccepted(): void {
        $token = 'ACMBMBDI77UJJ7CLNYIE62GRMORS52PN';
        $user = $this->createUser('default-token', $token);
        $code = OneTimePin::fromTokenKey($token, $user->username)->getOTP();

        self::assertSame($user->id, $this->authenticator->verify((int) $user->id, $code)?->id);
    }

    /**
     * Inserts a user with the supplied authenticator token.
     *
     * @param string $username User name.
     * @param string $token Authenticator secret.
     *
     * @return User
     *
     * @throws \Throwable If the database insert fails.
     */
    private function createUser(string $username, string $token): User {
        return $this->users->insert(new User([
            'username' => $username,
            'password' => 'hash',
            'token' => $token,
            'name' => $username,
            'email' => $username . '@example.com',
        ]));
    }
}
