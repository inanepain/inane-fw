<?php

/**
 * Character
 *
 * How the player character is defined.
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

final readonly class Character {
    /**
     * @param string               $type   Type id of the character.
     * @param bool                 $create Let the player fill in the fields.
     * @param list<string>         $fields Properties the player is asked for.
     * @param array<string, mixed> $values Predefined property values.
     */
    public function __construct(
        public string $type,
        public bool $create = false,
        public array $fields = [],
        public array $values = [],
    ) {}
}
