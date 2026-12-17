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

namespace Knot\Db\Table;

use Inane\Db\Table\AbstractTable;
use Knot\Db\Entity\DownloadCache;

/**
 * Table gateway for the download cache, keyed by URL.
 *
 * @method false|DownloadCache fetch(string $id)
 * @method DownloadCache insert(DownloadCache $entity)
 */
class DownloadCacheTable extends AbstractTable {
    // Database table name.
    protected string $table = 'download_cache';

    // Column names with their default values.
    protected array $columns = [
        'url'     => '',
        'total'   => 0,
        'created' => null,
    ];

    // The URL is a natural key, so no auto-increment.
    protected(set) string $primaryId = 'url';

    protected bool $autoIncrement = false;

    // Entity hydrated from table rows.
    protected string $entityClass = DownloadCache::class;
}
