<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Knot\Session\LoginChallenge;
use Knot\Session\LoginChallengePhase;
use Knot\Session\UserSession;
use PHPUnit\Framework\TestCase;

/**
 * Covers the pre-authentication session challenge lifecycle.
 */
final class LoginChallengeTest extends TestCase {
    /**
     * Clears the shared test session namespace.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        UserSession::clear();
    }

    /**
     * Stores a bounded challenge without granting a user session.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testChallengeIsStoredUntilItsExpiry(): void {
        $challenge = LoginChallenge::create(
            userId: 17,
            phase: LoginChallengePhase::Enrolment,
            now: 1000,
            secret: 'PENDINGSECRET234567',
        );
        $challenge->store();

        self::assertSame($challenge, LoginChallenge::current(1299));
        self::assertSame('PENDINGSECRET234567', LoginChallenge::current(1299)?->secret);
        self::assertFalse(UserSession::has('uid'));
        self::assertTrue(UserSession::has(LoginChallenge::SESSION_KEY));
        self::assertNull(LoginChallenge::current(1300));
        self::assertFalse(UserSession::has(LoginChallenge::SESSION_KEY));
    }

    /**
     * Replacing or clearing a challenge removes the previous pending state.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testChallengeCanBeReplacedAndCleared(): void {
        LoginChallenge::create(userId: 17, phase: LoginChallengePhase::Otp, now: 1000)->store();
        LoginChallenge::create(
            userId: 21,
            phase: LoginChallengePhase::Enrolment,
            now: 1001,
            secret: 'PENDINGSECRET234567',
        )->store();

        self::assertSame(21, LoginChallenge::current(1001)?->userId);
        self::assertSame(LoginChallengePhase::Enrolment, LoginChallenge::current(1001)?->phase);

        LoginChallenge::clear();
        self::assertNull(LoginChallenge::current(1001));
    }
}
