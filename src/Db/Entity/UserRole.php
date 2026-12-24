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

/**
 * The role of a user.
 */
enum UserRole: string {
    case User = 'user';
    case Admin = 'admin';
}
