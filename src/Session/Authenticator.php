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

use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use SensitiveParameter;

use function array_first;
use function hash_equals;
use function password_get_info;
use function password_hash;
use function password_needs_rehash;
use function password_verify;

use const PASSWORD_DEFAULT;

/**
 * Verifies a username and password.
 */
final class Authenticator {
    /**
     * Verified for unknown users, so they take as long as known ones.
     */
    private const string DUMMY_HASH = '$2y$12$cFtyu3wV/1aXxSVJR7cqAekSW3k0USIx/xn3Z8ehZ8724LDzIipqC';

    /**
     * @param UsersTable $users User records.
     */
    public function __construct(private readonly UsersTable $users) {
    }

    /**
     * Gets the user matching the credentials.
     *
     * A password stored as plain text is replaced by its hash when it matches.
     *
     * @param string $username Login name.
     * @param string $password Plain text password.
     *
     * @return User|null The user, or null when the credentials are wrong.
     *
     * @throws \Throwable If the database operation fails.
     */
    public function authenticate(string $username, #[SensitiveParameter] string $password): ?User {
        if ($username === '' || $password === '') return null;

        $user = array_first($this->users->find(['username', $username]));
        if ($user === null) {
            password_verify($password, self::DUMMY_HASH);

            return null;
        }

        $isHash = password_get_info($user->password)['algo'] !== null;
        $isValid = $isHash ? password_verify($password, $user->password) : hash_equals($user->password, $password);
        if (!$isValid) return null;

        if (!$isHash || password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
            $newPassword = password_hash($password, PASSWORD_DEFAULT);
            if ($user->id === null || !$this->users->updatePasswordIfUnchanged($user->id, $user->password, $newPassword)) {
                return null;
            }
            $user->password = $newPassword;
        }

        return $user;
    }
}
