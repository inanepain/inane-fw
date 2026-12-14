<?php

/**
 * inane-fw
 *
 * Inane Framework
 *
 * $Id$
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\PROJECT
 * @category PROJECT
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 *
 * _version_ $version
 *
 */

namespace Knot\Db\Table;

use Inane\Db\Table\AbstractTable;
use Knot\Db\Entity\DownloadCache;

/**
 * DownloadCacheTable
 *
 * @method false|DownloadCache fetch(string $id)
 * @method DownloadCache insert(DownloadCache $entity)
 */
class DownloadCacheTable extends AbstractTable {
    protected string $table = 'download_cache';

    protected array $columns = [
        'url'     => '',
        'created' => null,
    ];

    protected(set) string $primaryId = 'url';

    protected bool $autoIncrement = false;

    protected string $entityClass = DownloadCache::class;
}
