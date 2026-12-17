<?php

/**
 * Action
 *
 * Something an item can do.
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

final readonly class Action {
    /**
     * @param null|int               $counter  Maximum number of uses, unlimited when null.
     * @param array<string, Amount>  $stats    Stat strengths tested against and applied to the target.
     * @param null|string            $resisted Script shown when a fixed stat blocks the action.
     */
    public function __construct(
        public string $name,
        public string $script,
        public Target $target,
        public ?int $counter = null,
        public array $stats = [],
        public ?string $resisted = null,
    ) {}
}
