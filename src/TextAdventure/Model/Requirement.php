<?php

/**
 * Requirement
 *
 * An item the player must hold to enter a scene.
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

final readonly class Requirement {
    public function __construct(
        public string $item,
        public string $success = '',
        public string $failure = '',
    ) {}
}
