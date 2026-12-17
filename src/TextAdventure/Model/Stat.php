<?php

/**
 * Stat
 *
 * Definition of a stat that types, items and actions can use.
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

use Knot\TextAdventure\StatKind;

final readonly class Stat {
    /**
     * @param int   $regenAmount  Points recovered each interval, none when zero.
     * @param float $regenMinutes Minutes of play per interval.
     */
    public function __construct(
        public string $id,
        public string $name,
        public StatKind $kind,
        public int $regenAmount = 0,
        public float $regenMinutes = 0.0,
    ) {}

    public function regenerates(): bool {
        return $this->kind === StatKind::Regenerative && $this->regenAmount > 0 && $this->regenMinutes > 0;
    }
}
