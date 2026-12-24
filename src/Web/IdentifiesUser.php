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
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\inane-fw
 * @category inane-fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Web;

use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use Knot\Session\UserSession;

/**
 * Looks up the logged-in user.
 *
 * @version $Version$
 */
trait IdentifiesUser {
    /**
     * Gets the logged in user.
     *
     * @return User|null The user, or null when nobody is logged in.
     *
     * @throws \Throwable If the database or session operation fails.
     */
    protected function getIdentity(): ?User {
        if (!UserSession::has('uid')) return null;

        return $this->serviceManager->get(UsersTable::class)->fetch(UserSession::get('uid')) ?: null;
    }
}
