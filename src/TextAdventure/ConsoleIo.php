<?php

/**
 * ConsoleIo
 *
 * Plays the game on STDIN and STDOUT.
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

use RuntimeException;

final class ConsoleIo implements Input, Output {
    /**
     * {@inheritDoc}
     *
     * @throws RuntimeException If input ends before a choice is made.
     */
    public function choose(array $options): int {
        foreach ($options as $i => $label) {
            $this->write(' ' . ($i + 1) . ') ' . $label);
        }

        while (true) {
            echo '> ';
            $line = fgets(STDIN);

            if ($line === false) {
                throw new RuntimeException('Input closed.');
            }

            $n = (int)trim($line);

            if ($n >= 1 && $n <= count($options)) {
                return $n - 1;
            }

            $this->write('Please enter a number between 1 and ' . count($options) . '.');
        }
    }

    /**
     * {@inheritDoc}
     *
     * @throws RuntimeException If input ends before an answer is given.
     */
    public function ask(string $prompt): string {
        echo $prompt, ' ';
        $line = fgets(STDIN);

        if ($line === false) {
            throw new RuntimeException('Input closed.');
        }

        return trim($line);
    }

    /** {@inheritDoc} */
    public function write(string $text): void {
        echo $text, PHP_EOL;
    }
}
