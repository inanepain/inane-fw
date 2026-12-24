<?php

/**
 * Skeleton: Inane-FW
 *
 * Web or console application framework using the inanepain libraries.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author Philip Michael Raab<philip@cathedral.co.za>
 * @package skeleton\inane-fw
 * @category inane-fw
 *
 * @license UNLICENSE
 * @license https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

use Inane\ServiceManager\ServiceManager;

return [
	'appId' => 'inane-fw',
	'config' => [
		'glob_pattern' => realpath(__DIR__) . '/autoload/{{,*.}global,{,*.}local}.php',
		'allow_modifications' => false,
	],
	'view'   => [
		'path'   => 'views',
		'layout' => 'layouts/site',
	],
	'router' => [
		'splitQuerystring' => true,
		'home' => 'home',
		// 'refresh' keeps the 404/403 status, 'redirect' sends a 302.
		'onError' => 'refresh',
		'controller' => [
			'glob' => 'src/*/*Controller.php',
			'glob_ignore' => '/(Abstract)/',
			'default' => [],
		],
	],
	/**
	 * Default services
	 */
    ServiceManager::class => [
        'services' => [],
        'attributes' => [],
        'interfaces' => [],
    ],
	/**
	 * Server
	 */
	'server' => [
		'host' => '0.0.0.0',
		'port' => 9501,
	],
	'components' => [],
];
