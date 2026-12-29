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

use Exception;
use Inane\Auth\TwoFactor\OneTimePin;
use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;

use function preg_match;
use function strlen;

/**
 * Verifies one-time pins against the user's current stored token.
 *
 * @version $Version$
 */
final readonly class OtpAuthenticator {
    private const int MINIMUM_SECRET_LENGTH = 16;
    /**
     * @param UsersTable $users User records.
     * @param OtpAttemptLimiter $limiter Persistent per-user attempt limiter.
     */
    public function __construct(
        private UsersTable $users,
        private OtpAttemptLimiter $limiter,
    ) {
    }

    /**
     * Checks whether a user is currently locked out.
     *
     * @param int $userId User identifier.
     *
     * @return bool True while the lock is active.
     *
     * @throws \Throwable If the limiter database is unavailable.
     */
    public function isLocked(int $userId): bool {
        return $this->limiter->isLocked($userId);
    }

    /**
     * Verifies an OTP against the user's current stored token.
     *
     * @param int $userId User identifier.
     * @param string $code Six-digit OTP string.
     *
     * @return User|null The user after successful verification, or null on failure.
     *
     * @throws \Throwable If the user or limiter database cannot be read.
     */
    public function verify(int $userId, string $code): ?User {
        $user = $this->users->fetch($userId);
        if (!$user instanceof User) return null;
        if (!$this->verifyPendingSecret(userId: $userId, secret: $user->token ?? '', code: $code, account: $user->username)) return null;

        return $user;
    }

    /**
     * Verifies an OTP against a supplied secret and records the result.
     *
     * @param int $userId User identifier.
     * @param string $secret Stored or pending authenticator secret.
     * @param string $code Six-digit OTP string.
     * @param string $account Account name used by the authenticator library.
     *
     * @return bool True when the code matches the secret.
     *
     * @throws \Throwable If the limiter database is unavailable.
     */
    public function verifyPendingSecret(int $userId, string $secret, string $code, string $account = ''): bool {
        if ($this->limiter->isLocked($userId)) return false;

        $valid = false;
        if (
            strlen($secret) >= self::MINIMUM_SECRET_LENGTH
            && preg_match('/\A[A-Za-z2-7]+\z/', $secret) === 1
            && preg_match('/\A[0-9]{6}\z/', $code) === 1
        ) {
            try {
                $valid = OneTimePin::fromTokenKey($secret, $account)->verifyOTP($code);
            } catch (Exception) {
                $valid = false;
            }
        }

        if (!$valid) {
            $this->limiter->recordFailure($userId);

            return false;
        }

        $this->limiter->recordSuccess($userId);

        return true;
    }
}
