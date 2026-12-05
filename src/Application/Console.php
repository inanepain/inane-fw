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

    /**
     * The singleton instance of the application.
     */
    private static Console $instance;

    /**
     * Returns the singleton instance of the application.
     *
     * @return Console The application instance.
     *
     * @throws Exception|\Throwable If an error occurs while creating the application instance.
     */
    public static function app(): self {
        // Create the application lazily on first access.
        if (!isset(self::$instance)) self::$instance = new static(Config::fromConfigFile());

        return self::$instance;
    }

    /**
     * @inheritDoc
     *
     * Gives all table classes access to the shared database adapter.
     */
    protected function configureServices(): void {
        // Resolve the adapter once from the service manager.
        AbstractTable::$db = $this->serviceManager->get(Adapter::class);
    }
}
