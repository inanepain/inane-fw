<?php

/**
 * Item
 *
 * A specific object in the game, an instance of a type.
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

final readonly class Item {
    /**
     * @param array<string, mixed>    $values    Property values, including name.
     * @param array<string, Action>   $actions   Actions added to or replacing the type's.
     * @param array<string, Response> $responses Responses added to or replacing the type's.
     * @param array<string, int>      $stats     Stat values replacing the type's.
     */
    public function __construct(
        public string $id,
        public string $type,
        public array $values = [],
        public array $actions = [],
        public array $responses = [],
        public array $stats = [],
    ) {}
}
