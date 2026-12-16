<?php

declare(strict_types = 1);

namespace Knot\Tests\TextAdventure;

use Knot\TextAdventure\Input;
use Knot\TextAdventure\Output;
use OutOfBoundsException;

/**
 * Feeds a game fixed answers and records everything it prints.
 */
final class ScriptedIo implements Input, Output {
    public string $text = '';

    /**
     * @param list<int>    $picks   Zero-based menu choices, in order.
     * @param list<string> $answers Free-text answers, in order.
     */
    public function __construct(private array $picks = [], private array $answers = []) {}

    /**
     * {@inheritDoc}
     *
     * @throws OutOfBoundsException If the script has no more picks.
     */
    public function choose(array $options): int {
        if ($this->picks === []) {
            throw new OutOfBoundsException('Out of picks at: ' . implode(' | ', $options));
        }

        return array_shift($this->picks);
    }

    /**
     * {@inheritDoc}
     *
     * @throws OutOfBoundsException If the script has no more answers.
     */
    public function ask(string $prompt): string {
        if ($this->answers === []) {
            throw new OutOfBoundsException("Out of answers at: $prompt");
        }

        return array_shift($this->answers);
    }

    public function write(string $text): void {
        $this->text .= $text . "\n";
    }
}
