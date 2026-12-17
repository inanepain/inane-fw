<?php

/**
 * Transition
 *
 * A multi-step walk through a wallpaper scene on the way to an exit's destination.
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

namespace Knot\TextAdventure\Model;

final readonly class Transition {
    /**
     * @param string $scene Wallpaper scene walked through.
     * @param int    $steps Number of steps taken.
     */
    public function __construct(
        public string $scene,
        public int $steps,
    ) {}
}
