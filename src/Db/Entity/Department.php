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

namespace Knot\Db\Entity;

use Inane\Db\Entity\AbstractEntity;
use Knot\Db\Table\DepartmentsTable;

/**
 * Department
 */
class Department extends AbstractEntity {
    protected string $dataTableClass = DepartmentsTable::class;

    /**
     * @var array An array to hold torrent properties.
     */
    protected array $data = [
        'id' => null,
        'name' => '',
        'desc' => '',
    ];

    /**
     * @var int|null The id of the user.
     */
    public int|null $id {
        get => $this->data[__PROPERTY__];
        set(int|null $value) {
            $this->data[__PROPERTY__] = $value;
        }
    }

    /**
     * @var string The name of the user.
     */
    public string $name {
        get => $this->data[__PROPERTY__];
        set {
            $this->data[__PROPERTY__] = $value;
        }
    }

    /**
     * @var string The description, read only from the database as `desc` is an SQL keyword and is not saved.
     */
    public string $desc {
        get => $this->data[__PROPERTY__];
        set {
            $this->data[__PROPERTY__] = $value;
        }
    }

    /**
     * Retrieves a department by its id, including the description.
     *
     * @param int|string $id The id of the department.
     *
     * @return bool True if found.
     *
     * @throws \Throwable If the database operation fails.
     */
    public function fetch(int|string $id): bool {
        $result = $this->dataTable->fetch($id);
        if ($result === false) return false;

        $this->updateData($result->toArray());

        return true;
    }
}
