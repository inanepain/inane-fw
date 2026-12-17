<?php

/**
 * Tone
 *
 * How a line of output should look.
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

enum Tone {
    case Plain;
    case Heading;
    case Notice;
    case Success;
    case Danger;
    case Item;
}
