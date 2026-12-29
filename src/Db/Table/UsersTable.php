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
 * @package  knox\db
 * @category db
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Db\Table;

use Inane\Db\Table\AbstractTable;
use Knot\Db\Entity\User;
use PDO;

/**
 * UsersTable
 *
 * @method false|User fetch(string|int|float $id)
 * @method User[] fetchAll()
 * @method User[] find(array $conditions)
 * @method User insert(User $entity)
 * @method User update(User $entity)
 * @method bool delete(User $entity)
 */
class UsersTable extends AbstractTable {
    protected string $table = 'users';
    protected(set) string $primaryId = 'id';
    protected string $entityClass = User::class;

    /**
     * Enrols a token only when the user has not enrolled already.
     *
     * @param int $id User identifier.
     * @param string $token Authenticator secret.
     *
     * @return bool True when exactly one row was updated.
     *
     * @throws \Throwable If the database operation fails.
     */
    public function enrolTokenIfEmpty(int $id, string $token): bool {
        if ($token === '') return false;

        $statement = static::$db->getDriver()->prepare(
            "UPDATE users SET token = :token WHERE id = :id AND (token IS NULL OR token = '')",
        );
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->bindValue(':token', $token, PDO::PARAM_STR);
        $statement->execute();

        return $statement->rowCount() === 1;
    }

    /**
     * Replaces a password only if it still matches the value that was verified.
     *
     * @param int $id User identifier.
     * @param string $expectedPassword Verified password value.
     * @param string $password New password hash.
     *
     * @return bool True when exactly one row was updated.
     *
     * @throws \Throwable If the database operation fails.
     */
    public function updatePasswordIfUnchanged(int $id, string $expectedPassword, string $password): bool {
        $statement = static::$db->getDriver()->prepare(
            'UPDATE users SET password = :password WHERE id = :id AND password = :expectedPassword',
        );
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->bindValue(':expectedPassword', $expectedPassword, PDO::PARAM_STR);
        $statement->bindValue(':password', $password, PDO::PARAM_STR);
        $statement->execute();

        return $statement->rowCount() === 1;
    }
}
