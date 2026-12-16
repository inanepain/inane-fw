<?php

/**
 * Target
 *
 * What an action or response is aimed at.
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

use Knot\TextAdventure\TargetKind;

final readonly class Target {
    /**
     * @param TargetKind  $kind What sort of thing is targeted.
     * @param null|string $ref  Type id for `type`, scene id for `scene`.
     */
    public function __construct(
        public TargetKind $kind,
        public ?string $ref = null,
    ) {}
}
