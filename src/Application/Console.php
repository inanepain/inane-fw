<?php

/**
 * Framework
 *
 * Inane Library
 *
 * $Id$
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\fw
 * @category fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 *
 * _version_ $version
 */

declare(strict_types=1);

namespace Knot\Application;

use Exception;
use Inane\App\ApplicationInterface;
use Inane\Config\Config;
use Inane\Db\Adapter\Adapter;
use Inane\Db\Table\AbstractTable;
use Inane\Mvc\Application\AbstractConsole;

/**
 * The console application.
 *
 * Adds the database and session handling to the library base.
 */
class Console extends AbstractConsole implements ApplicationInterface {
    use ConfiguresSession;

    private static Console $instance;

    /**
     * Returns the singleton instance of the application.
     *
     * @return Console The application instance.
     *
     * @throws Exception If an error occurs while creating the application instance.
     */
    public static function app(): self {
        if (!isset(self::$instance)) self::$instance = new static(Config::fromConfigFile());

        return self::$instance;
    }

    /**
     * @inheritDoc
     */
    protected function configureServices(): void {
        AbstractTable::$db = $this->serviceManager->get(Adapter::class);
    }
}
