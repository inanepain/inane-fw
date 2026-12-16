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
     *
     * @return int Zero-based index of the chosen option.
     */
    public function choose(array $options): int;

    /**
     * Ask the player for free text.
     *
     * @param string $prompt Question to show.
     *
     * @return string The trimmed answer.
     */
    public function ask(string $prompt): string;
}
