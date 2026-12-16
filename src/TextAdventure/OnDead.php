<?php

/**
 * OnDead
 *
 * What happens when the player can not continue.
 *
 * PHP version 8.5
 *
 * @package  inane-fw
 * @category text-adventure
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Knot\TextAdventure;

enum OnDead: string {
    case Rewind  = 'rewind';
    case Restart = 'restart';
    case Exit    = 'exit';
}
