<?php

/**
 * Ending
 *
 * How a scene ends the game.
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

enum Ending: string {
    case Complete = 'complete';
    case Dead     = 'dead';
}
