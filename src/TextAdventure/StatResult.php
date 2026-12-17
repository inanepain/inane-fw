<?php

/**
 * StatResult
 *
 * What an action's stats did to its target.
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

use Knot\TextAdventure\Model\Stat;

final readonly class StatResult {
    /**
     * @param bool                                                 $resisted Whether a fixed stat blocked the action.
     * @param list<array{stat: Stat, amount: int, left: int}>      $damage   Regenerative stats that were reduced.
     * @param null|Stat                                            $depleted First stat that ran out, if any.
     */
    public function __construct(
        public bool $resisted = false,
        public array $damage = [],
        public ?Stat $depleted = null,
    ) {}
}
