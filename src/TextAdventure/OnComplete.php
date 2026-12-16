<?php

/**
 * OnComplete
 *
 * What happens after a completed game.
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

enum OnComplete: string {
    case Credits = 'credits';
    case Exit    = 'exit';
}
