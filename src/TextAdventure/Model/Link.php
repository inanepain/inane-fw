<?php

/**
 * Link
 *
 * A choice leading from one scene to another.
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

final readonly class Link {
    /**
     * @param string       $scene    Target scene id.
     * @param string       $label    Choice text shown to the player.
     * @param list<Requirement> $requires   Items needed to take this choice.
     * @param null|Transition   $transition Multi-step walk taken to reach the destination.
     */
    public function __construct(
        public string $scene,
        public string $label,
        public array $requires = [],
        public ?Transition $transition = null,
    ) {}
}
