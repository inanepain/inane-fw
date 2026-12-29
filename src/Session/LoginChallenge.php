<?php

/**
 * inane-fw
 *
 * Inane Framework
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\inane-fw
 * @category inane-fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Session;

use InvalidArgumentException;

/**
 * Short-lived state for a password-verified login.
 *
 * @version $Version$
 */
final readonly class LoginChallenge {
    public const string SESSION_KEY = 'loginChallenge';

    private const int LIFETIME_SECONDS = 300;

    /**
     * @param int $userId User identifier.
     * @param LoginChallengePhase $phase Required next login state.
     * @param int $expiresAt Challenge expiry as a Unix timestamp.
     * @param string|null $secret Pending enrolment secret, when applicable.
     *
     * @throws InvalidArgumentException If the user identifier or phase-specific secret is invalid.
     */
    public function __construct(
        public int $userId,
        public LoginChallengePhase $phase,
        public int $expiresAt,
        public ?string $secret = null,
    ) {
        if ($userId < 1) throw new InvalidArgumentException('A login challenge requires a valid user identifier.');
        if ($phase === LoginChallengePhase::Enrolment && ($secret === null || $secret === '')) {
            throw new InvalidArgumentException('An enrolment challenge requires a pending secret.');
        }
        if ($phase === LoginChallengePhase::Otp && $secret !== null) {
            throw new InvalidArgumentException('An OTP challenge cannot contain an enrolment secret.');
        }
    }

    /**
     * Creates a challenge with a five-minute lifetime.
     *
     * @param int $userId User identifier.
     * @param LoginChallengePhase $phase Required next login state.
     * @param int|null $now Current Unix timestamp, or null to use the system clock.
     * @param string|null $secret Pending enrolment secret, when applicable.
     *
     * @return self
     *
     * @throws InvalidArgumentException If the user identifier or phase-specific secret is invalid.
     */
    public static function create(
        int $userId,
        LoginChallengePhase $phase,
        ?int $now = null,
        ?string $secret = null,
    ): self {
        return new self($userId, $phase, ($now ?? time()) + self::LIFETIME_SECONDS, $secret);
    }

    /**
     * Stores this challenge in the server-side user session.
     *
     * @return void
     *
     * @throws \Throwable If the session operation fails.
     */
    public function store(): void {
        UserSession::set(self::SESSION_KEY, $this);
    }

    /**
     * Retrieves and validates the pending challenge, clearing it when expired or malformed.
     *
     * @param int|null $now Current Unix timestamp, or null to use the system clock.
     *
     * @return self|null A valid pending challenge, or null when none exists.
     *
     * @throws \Throwable If the session operation fails.
     */
    public static function current(?int $now = null): ?self {
        $challenge = UserSession::get(self::SESSION_KEY);
        if (
            !$challenge instanceof self
            || $challenge->userId < 1
            || $challenge->expiresAt <= ($now ?? time())
            || ($challenge->phase === LoginChallengePhase::Enrolment && ($challenge->secret === null || $challenge->secret === ''))
            || ($challenge->phase === LoginChallengePhase::Otp && $challenge->secret !== null)
        ) {
            self::clear();

            return null;
        }

        return $challenge;
    }

    /**
     * Removes the pending challenge from the server-side session.
     *
     * @return void
     *
     * @throws \Throwable If the session operation fails.
     */
    public static function clear(): void {
        UserSession::delete(self::SESSION_KEY);
    }
}
