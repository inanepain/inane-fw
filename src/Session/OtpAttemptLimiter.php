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

use Inane\Db\Adapter\AdapterInterface;
use PDO;

/**
 * Tracks OTP failures and temporary per-user locks in the database.
 *
 * @version $Version$
 */
final readonly class OtpAttemptLimiter {
    private const int MAX_FAILURES = 5;
    private const int LOCK_SECONDS = 900;

    /**
     * @param AdapterInterface $database Database containing users and OTP attempts.
     */
    public function __construct(private AdapterInterface $database) {
    }

    /**
     * Checks whether a user is currently locked and clears an expired lock.
     *
     * @param int $userId User identifier.
     * @param int|null $now Current Unix timestamp, or null to use the system clock.
     *
     * @return bool True while the user's lock is active.
     *
     * @throws \Throwable If the limiter database is unavailable.
     */
    public function isLocked(int $userId, ?int $now = null): bool {
        $now ??= time();
        $database = $this->database->getDriver();

        $statement = $database->prepare(
            'DELETE FROM otp_attempts WHERE user_id = :user_id AND locked_until IS NOT NULL AND locked_until <= :now',
        );
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':now', $now, PDO::PARAM_INT);
        $statement->execute();

        $statement = $database->prepare('SELECT locked_until FROM otp_attempts WHERE user_id = :user_id');
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->execute();
        $lockedUntil = $statement->fetchColumn();

        return $lockedUntil !== false && $lockedUntil !== null && (int) $lockedUntil > $now;
    }

    /**
     * Records one failed OTP attempt and activates the lock on the fifth failure.
     *
     * @param int $userId User identifier.
     * @param int|null $now Current Unix timestamp, or null to use the system clock.
     *
     * @return void
     *
     * @throws \Throwable If the limiter database is unavailable.
     */
    public function recordFailure(int $userId, ?int $now = null): void {
        $now ??= time();
        $database = $this->database->getDriver();
        $statement = $database->prepare(<<<'SQL'
            INSERT INTO otp_attempts (user_id, failed_attempts, locked_until)
            VALUES (:user_id, 1, NULL)
            ON CONFLICT (user_id) DO UPDATE SET
                failed_attempts = CASE
                    WHEN otp_attempts.locked_until IS NOT NULL AND otp_attempts.locked_until <= :reset_before THEN 1
                    ELSE otp_attempts.failed_attempts + 1
                END,
                locked_until = CASE
                    WHEN otp_attempts.locked_until IS NOT NULL AND otp_attempts.locked_until <= :clear_before THEN NULL
                    WHEN otp_attempts.locked_until IS NULL AND otp_attempts.failed_attempts + 1 >= :max_failures THEN :lock_until
                    ELSE otp_attempts.locked_until
                END
            WHERE otp_attempts.locked_until IS NULL OR otp_attempts.locked_until <= :eligible_before
            SQL);
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':reset_before', $now, PDO::PARAM_INT);
        $statement->bindValue(':clear_before', $now, PDO::PARAM_INT);
        $statement->bindValue(':lock_until', $now + self::LOCK_SECONDS, PDO::PARAM_INT);
        $statement->bindValue(':max_failures', self::MAX_FAILURES, PDO::PARAM_INT);
        $statement->bindValue(':eligible_before', $now, PDO::PARAM_INT);
        $statement->execute();
    }

    /**
     * Clears a user's failure count after successful verification.
     *
     * @param int $userId User identifier.
     *
     * @return void
     *
     * @throws \Throwable If the limiter database is unavailable.
     */
    public function recordSuccess(int $userId): void {
        $statement = $this->database->getDriver()->prepare('DELETE FROM otp_attempts WHERE user_id = :user_id');
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->execute();
    }
}
