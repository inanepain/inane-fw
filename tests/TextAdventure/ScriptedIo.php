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

    /** Fake clock in seconds, moved on by each pick's delay. */
    public float $now = 0.0;

    /**
     * @param list<int>    $picks   Zero-based menu choices, in order.
     * @param list<string> $answers Free-text answers, in order.
     * @param list<float>  $delays  Seconds the player takes over each pick, zero when not given.
     */
    public function __construct(private array $picks = [], private array $answers = [], private array $delays = []) {}

    /**
     * {@inheritDoc}
     *
     * @throws OutOfBoundsException If the script has no more picks.
     */
    public function choose(array $options): int {
        if ($this->picks === []) {
            throw new OutOfBoundsException('Out of picks at: ' . implode(' | ', $options));
        }

        $this->now += array_shift($this->delays) ?? 0.0;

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
