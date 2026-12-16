<?php

/**
 * Input
 *
 * Source of player decisions.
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

interface Input {
    /**
     * Ask the player to pick one of the options.
     *
     * @param list<string> $options Choice labels.
     * @param null|float   $timeout Seconds the player has, unlimited when null.
     *
     * @return null|int Zero-based index of the chosen option, null if time ran out.
     */
    public function choose(array $options, ?float $timeout = null): ?int;

    /**
     * Ask the player for free text.
     *
     * @param string $prompt Question to show.
     *
     * @return string The trimmed answer.
     */
    public function ask(string $prompt): string;
}
