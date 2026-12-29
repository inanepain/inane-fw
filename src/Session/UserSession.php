<?php

/**
 * Playground: develop
 *
 * Rough environment for testing, developing and playing around with PHP odds and ends.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
 *
 * @author Philip Michael Raab<philip@cathedral.co.za>
 * @package playground\develop
 * @category develop
 *
 * @license UNLICENSE
 * @license https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Session;

use Inane\Session\SessionNamespace;

/**
 * User Session
 *
 * @version $Version$
 */
class UserSession extends SessionNamespace {
    /**
     * Namespace
     */
    protected const string SESSION_NAME = 'user';
}
