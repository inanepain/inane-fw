<?php

declare(strict_types=1);

namespace Knot\Database\Migrations;

use PDO;
use RuntimeException;
use Throwable;

/**
 * Migrates users.token to nullable storage and adds OTP attempt tracking.
 */
final class NullableUserTokenMigration {
    /**
     * Makes users.token nullable without changing existing rows or user-table objects.
     *
     * @param PDO $database SQLite connection.
     *
     * @return void
     *
     * @throws RuntimeException If the database schema cannot be migrated.
     * @throws Throwable If a database operation fails.
     */
    public static function migrate(PDO $database): void {
        if ($database->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new RuntimeException('The user token migration requires SQLite.');
        }
        if ($database->inTransaction()) throw new RuntimeException('The migration cannot run inside an existing transaction.');

        $foreignKeysEnabled = (int) $database->query('PRAGMA foreign_keys')->fetchColumn() === 1;
        if ($foreignKeysEnabled) $database->exec('PRAGMA foreign_keys = OFF');

        try {
            $database->beginTransaction();
            $tableSql = $database->query("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = 'users'")->fetchColumn();
            if (!is_string($tableSql)) throw new RuntimeException('The users table does not exist.');

            $columns = $database->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC);
            $tokenColumn = null;
            foreach ($columns as $column) {
                if ($column['name'] === 'token') {
                    $tokenColumn = $column;
                    break;
                }
            }
            if ($tokenColumn === null) throw new RuntimeException('The users.token column does not exist.');

            if ((int) $tokenColumn['notnull'] === 1 || $tokenColumn['dflt_value'] !== null) {
                self::rebuildUsersTable($database, $tableSql, $columns);
            }

            $attemptsTableExists = (int) $database->query(
                "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = 'otp_attempts'",
            )->fetchColumn() === 1;
            if (!$attemptsTableExists) {
                $attemptsSchema = file_get_contents(__DIR__ . '/../main/otp_attempts.sql');
                if (!is_string($attemptsSchema)) throw new RuntimeException('The OTP attempts schema could not be read.');
                $database->exec($attemptsSchema);
            }
            if ($database->query('PRAGMA foreign_key_check')->fetch(PDO::FETCH_ASSOC) !== false) {
                throw new RuntimeException('The migration would leave a foreign-key violation.');
            }
            $database->commit();
        } catch (Throwable $exception) {
            if ($database->inTransaction()) $database->rollBack();
            throw $exception;
        } finally {
            if ($foreignKeysEnabled) $database->exec('PRAGMA foreign_keys = ON');
        }
    }

    /**
     * Rebuilds the users table while retaining its explicit indexes and triggers.
     *
     * @param PDO $database SQLite connection.
     * @param string $tableSql Original users table definition.
     * @param array<int, array<string, mixed>> $columns Original users columns.
     *
     * @return void
     *
     * @throws RuntimeException If the previous schema is not a supported variant.
     * @throws Throwable If a database operation fails.
     */
    private static function rebuildUsersTable(PDO $database, string $tableSql, array $columns): void {
        $sequence = $database->query("SELECT seq FROM sqlite_sequence WHERE name = 'users'")->fetchColumn();
        $objects = $database->query("SELECT sql FROM sqlite_master WHERE tbl_name = 'users' AND type IN ('index', 'trigger') AND sql IS NOT NULL ORDER BY type, name")
            ->fetchAll(PDO::FETCH_COLUMN);
        $nullableSql = preg_replace(
            '/^([ \t]*token[ \t]+TEXT)(?:[ \t]+DEFAULT[ \t]+\'(?:\'\'|[^\'])*\')?(?:[ \t]+NOT[ \t]+NULL)?(?=[ \t]*,?[ \t]*$)/mi',
            '$1',
            $tableSql,
            1,
            $tokenMatches,
        );
        if (!is_string($nullableSql) || $tokenMatches !== 1) {
            throw new RuntimeException('The users.token declaration is not a supported schema variant.');
        }

        $temporarySql = preg_replace(
            '/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"users"|`users`|\[users\]|users)\s*\(/i',
            'CREATE TABLE users__nullable_token_migration (',
            $nullableSql,
            1,
            $tableMatches,
        );
        if (!is_string($temporarySql) || $tableMatches !== 1) {
            throw new RuntimeException('The users table definition is not a supported schema variant.');
        }

        $columnNames = array_map(
            static fn(array $column): string => '"' . str_replace('"', '""', (string) $column['name']) . '"',
            $columns,
        );
        $columnList = implode(', ', $columnNames);
        $database->exec($temporarySql);
        $database->exec("INSERT INTO users__nullable_token_migration ($columnList) SELECT $columnList FROM users");
        $database->exec('DROP TABLE users');
        $database->exec('ALTER TABLE users__nullable_token_migration RENAME TO users');
        if ($sequence !== false && is_numeric($sequence)) {
            $sequenceUpdate = $database->prepare("UPDATE sqlite_sequence SET seq = MAX(seq, :sequence) WHERE name = 'users'");
            $sequenceUpdate->bindValue(':sequence', (int) $sequence, PDO::PARAM_INT);
            $sequenceUpdate->execute();

            $sequenceExists = (int) $database->query("SELECT COUNT(*) FROM sqlite_sequence WHERE name = 'users'")->fetchColumn() === 1;
            if (!$sequenceExists) {
                $sequenceInsert = $database->prepare("INSERT INTO sqlite_sequence (name, seq) VALUES ('users', :sequence)");
                $sequenceInsert->bindValue(':sequence', (int) $sequence, PDO::PARAM_INT);
                $sequenceInsert->execute();
            }
        }

        foreach ($objects as $objectSql) {
            if (is_string($objectSql)) $database->exec($objectSql);
        }
    }
}