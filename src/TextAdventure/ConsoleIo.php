<?php

/**
 * ConsoleIo
 *
 * Plays the game on STDIN and STDOUT, with colour and a live countdown.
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

use Inane\Cli\Pencil\Colour;
use Inane\Cli\Pencil\Style;
use RuntimeException;

final class ConsoleIo implements Input, Output {
    /** Seconds-left warnings shown while waiting on a timed choice. */
    private const array MARKS = [30, 15, 10, 5, 3, 2, 1];

    private readonly bool $colour;

    /** Input read from STDIN but not yet used. */
    private string $buffer = '';

    /**
     * @param null|bool $colour Force colour on or off, detected from the terminal when null.
     */
    public function __construct(?bool $colour = null) {
        $this->colour = $colour ?? (stream_isatty(STDOUT) && getenv('NO_COLOR') === false);
    }

    /**
     * {@inheritDoc}
     *
     * @throws RuntimeException If input ends before a choice is made.
     */
    public function choose(array $options, ?float $timeout = null): ?int {
        foreach ($options as $i => $label) {
            $this->write(' ' . ($i + 1) . ') ' . $label);
        }

        $deadline = $timeout === null ? null : microtime(true) + $timeout;
        $marks    = $timeout === null ? [] : array_values(array_filter(self::MARKS, static fn (int $m): bool => $m < $timeout));

        while (true) {
            echo '> ';
            $line = $this->readLine($deadline, $marks);

            if ($line === false) {
                throw new RuntimeException('Input closed.');
            }

            if ($line === null) {
                echo PHP_EOL;

                return null;
            }

            $n = (int)trim($line);

            if ($n >= 1 && $n <= count($options)) {
                return $n - 1;
            }

            $this->write('Please enter a number between 1 and ' . count($options) . '.', Tone::Notice);
        }
    }

    /**
     * {@inheritDoc}
     *
     * @throws RuntimeException If input ends before an answer is given.
     */
    public function ask(string $prompt): string {
        echo $prompt, ' ';
        $marks = [];
        $line  = $this->readLine(null, $marks);

        if ($line === false) {
            throw new RuntimeException('Input closed.');
        }

        return trim((string)$line);
    }

    /** {@inheritDoc} */
    public function write(string $text, Tone $tone = Tone::Plain): void {
        echo $this->style($text, $tone), PHP_EOL;
    }

    /**
     * Read one line, announcing the seconds left as the deadline nears.
     *
     * @param null|float $deadline Clock time to give up at, never when null.
     * @param list<int>  $marks    Warnings still to show, largest first.
     *
     * @return false|null|string The line, false when input has ended, null when time ran out.
     *
     * @throws RuntimeException If STDIN can not be waited on.
     */
    private function readLine(?float $deadline, array &$marks): false|null|string {
        while (($pos = strpos($this->buffer, "\n")) === false) {
            if (feof(STDIN)) {
                $rest         = $this->buffer;
                $this->buffer = '';

                return $rest === '' ? false : $rest;
            }

            $wait = null;

            if ($deadline !== null) {
                $left = $deadline - microtime(true);

                if ($left <= 0) {
                    return null;
                }

                while ($marks !== [] && $left <= $marks[0]) {
                    $mark = array_shift($marks);

                    echo PHP_EOL, $this->style("[$mark " . ($mark === 1 ? 'second' : 'seconds') . ' left]', Tone::Notice), PHP_EOL, '> ';
                }

                $wait = $marks === [] ? $left : $left - $marks[0];
            }

            $read = [STDIN];
            $none = null;
            $n    = $wait === null
                ? stream_select($read, $none, $none, null)
                : stream_select($read, $none, $none, (int)$wait, (int)(($wait - (int)$wait) * 1_000_000));

            if ($n === false) {
                throw new RuntimeException('Could not wait for input.');
            }

            if ($n > 0) {
                $chunk = fread(STDIN, 8192);

                if ($chunk !== false && $chunk !== '') {
                    $this->buffer .= $chunk;
                }
            }
        }

        $line         = substr($this->buffer, 0, $pos);
        $this->buffer = substr($this->buffer, $pos + 1);

        return $line;
    }

    private function style(string $text, Tone $tone): string {
        if (!$this->colour || $text === '') {
            return $text;
        }

        return match ($tone) {
            Tone::Plain   => $text,
            Tone::Heading => Colour::Cyan->text($text, Style::Bold),
            Tone::Notice  => Colour::Yellow->text($text),
            Tone::Success => Colour::Green->text($text),
            Tone::Danger  => Colour::Red->text($text),
            Tone::Item    => Colour::Purple->text($text),
        };
    }
}
