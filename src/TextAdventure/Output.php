<?php

/**
 * Output
 *
 * Destination for game text.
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

interface Output {
    /**
     * Print a line of text.
     *
     * @param string $text Text to print.
     * @param Tone   $tone How the line should look, if the output can show it.
     */
    public function write(string $text, Tone $tone = Tone::Plain): void;
}
