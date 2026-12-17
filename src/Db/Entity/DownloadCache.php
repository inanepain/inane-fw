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

namespace Knot\Db\Entity;

use Inane\Db\Entity\AbstractEntity;
use Knot\Db\Table\DownloadCacheTable;

/**
 * Cached download record, keyed by source URL.
 */
class DownloadCache extends AbstractEntity {
    // Table class used to persist this entity.
    protected string $dataTableClass = DownloadCacheTable::class;

    // Default values; keys mirror the table columns.
    protected array $data = [
        'url'     => '',
        'total'   => 0,
        'created' => null,
    ];

    // Source URL (primary key).
    public string $url {
        get => $this->data[__PROPERTY__];
        set => $this->data[__PROPERTY__] = $value;
    }

    // Total items recorded for the URL.
    public int $total {
        get => $this->data[__PROPERTY__];
        set => $this->data[__PROPERTY__] = $value;
    }

    // Creation time as a Unix timestamp, null until set.
    public ?int $created {
        get => $this->data[__PROPERTY__];
        set => $this->data[__PROPERTY__] = $value;
    }
}
