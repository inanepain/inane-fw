<?php

declare(strict_types=1);

namespace Knot\Tests\Db;

use Inane\Db\Adapter\Adapter;
use Knot\Db\Entity\Department;
use Knot\Db\Entity\User;
use Knot\Db\Table\DepartmentsTable;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Covers the department of a user.
 */
final class UserDepartmentTest extends TestCase {
    /**
     * Creates an in-memory departments table with one department.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        DepartmentsTable::$db = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:']);
        $schema = file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/departments.sql');
        if (!is_string($schema)) throw new RuntimeException('The departments schema could not be read.');
        DepartmentsTable::$db->getDriver()->exec($schema);
        DepartmentsTable::$db->getDriver()->exec("INSERT INTO departments (id, name) VALUES (2, 'Sales')");
    }

    /**
     * The department is read from the departments table.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testLookup(): void {
        $department = new User(['iddepartment' => 2])->department;

        self::assertSame(2, $department->id);
        self::assertSame('Sales', $department->name);
    }

    /**
     * Assigning a department stores its id.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testAssign(): void {
        $user = new User();
        $user->department = new Department(['id' => 2]);

        self::assertSame(2, $user->iddepartment);
    }

    /**
     * A missing department is reported.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testMissing(): void {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains('Department not found: 9');

        new User(['iddepartment' => 9])->department;
    }

    /**
     * Fetching into a department reads its description.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testFetchDescription(): void {
        DepartmentsTable::$db->getDriver()->exec("UPDATE departments SET \"desc\" = 'Sells' WHERE id = 2");
        $department = new Department();

        self::assertTrue($department->fetch(2));
        self::assertSame('Sells', $department->desc);
    }
}
