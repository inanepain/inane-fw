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

use Inane\Session\SessionManager;
use Throwable;

/**
 * Shared session setup for Knot applications.
 */
trait ConfiguresSession {
    /**
     * Configures the session settings for the application.
     *
     * @return void
     *
     * @throws Throwable If configuration lookup or session initialisation fails.
     */
    protected function configureSession(): void {
        if (!isset($_SESSION)) {
            SessionManager::init([
                'name'            => $this->config->appId,
                'cookie_samesite' => 'Strict',
                'remember_me'     => true,
            ]);
        }
    }
}
