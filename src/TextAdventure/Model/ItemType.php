<?php

/**
 * ItemType
 *
 * Defines the properties, actions and responses shared by a group of items.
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

final readonly class ItemType {
    /**
     * @param array<string, Property> $properties Properties by name.
     * @param array<string, Action>   $actions    Actions by name.
     * @param array<string, Response> $responses  Responses by name.
     * @param bool                    $portable   Whether items of this type can be picked up.
     * @param array<string, int>      $stats      Stat values for items of this type.
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $description = '',
        public array $properties = [],
        public array $actions = [],
        public array $responses = [],
        public bool $portable = true,
        public array $stats = [],
    ) {}
}
