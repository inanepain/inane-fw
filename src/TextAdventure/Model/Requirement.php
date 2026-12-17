<?php

/**
 * Requirement
 *
 * An item the player must hold, or have given away, to enter a scene or take a choice.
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
    /**
     * @param null|string $givenTo Item id the item must have been given to, merely held when null.
     */
    public function __construct(
        public string $item,
        public string $success = '',
        public string $failure = '',
        public ?string $givenTo = null,
    ) {}
}
