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

namespace Knot\Db\Entity;

use Inane\Db\Entity\AbstractEntity;
use Knot\Db\Table\DownloadCacheTable;

/**
 * DownloadCache
 */
class DownloadCache extends AbstractEntity {
    protected string $dataTableClass = DownloadCacheTable::class;

    protected array $data = [
        'url'     => '',
        'created' => null,
    ];

    public string $url {
        get => $this->data[__PROPERTY__];
        set => $this->data[__PROPERTY__] = $value;
    }

    public ?int $created {
        get => $this->data[__PROPERTY__];
        set => $this->data[__PROPERTY__] = $value;
    }
}
