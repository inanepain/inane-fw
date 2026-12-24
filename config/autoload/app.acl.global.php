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
 * @package  skeleton\inane-fw
 * @category inane-fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

use Knot\Db\Entity\UserRole;

/**
 * Web access control list.
 *
 * Resources are route names, a route not listed here is denied to everyone.
 */
$allow = static fn(?string $role, ?string $resource): array => [
    'type'      => 'allow',
    'role'      => $role,
    'resource'  => $resource,
    'privilege' => 'access',
];

$guest = 'guest';
$user = UserRole::User->value;
$admin = UserRole::Admin->value;

$guestRoutes = [
    'home',
    'view',
    'session',
    'info',
    'new',
    'login',
    'logout',
];
$userRoutes = [
    'view.item',
    'widgets',
    'profile',
];
$adminRoutes = [
    'download',
    'download-qsp',
    'developer.json',
    'developer.text',
];

return [
    'acl' => [
        'privileges' => ['access'],
        'roles'      => [
            $guest => [],
            $user  => [$guest],
            $admin => [$user],
        ],
        // Flat: a parent resource would pass its guest access on to its children.
        'resources'  => array_fill_keys([
            ...$guestRoutes,
            ...$userRoutes,
            ...$adminRoutes,
        ], null),
        'rules'      => [
            ...array_map(static fn(string $route): array => $allow($guest, $route), $guestRoutes),
            ...array_map(static fn(string $route): array => $allow($user, $route), $userRoutes),
            ...array_map(static fn(string $route): array => $allow($admin, $route), $adminRoutes),
            $allow($admin, null),
        ],
    ],
];
