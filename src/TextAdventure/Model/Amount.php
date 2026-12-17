<?php

/**
 * Amount
 *
 * A stat strength on an action: a fixed number, a random range, or the acting item's own value.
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

final readonly class Amount {
    /**
     * @param bool $fromActor Use the acting item's own value of the stat instead.
     */
    public function __construct(
        public int $min = 0,
        public int $max = 0,
        public bool $fromActor = false,
    ) {}

    /**
     * Read an amount from config: `2`, `"2"`, `"1/3"` (random 1 to 3) or `"this"`.
     *
     * @param mixed $value Raw config value.
     *
     * @return null|self Null when the value is not a valid amount.
     */
    public static function parse(mixed $value): ?self {
        if (is_int($value) || is_float($value)) {
            return $value >= 0 ? new self((int)$value, (int)$value) : null;
        }

        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === 'this') {
            return new self(fromActor: true);
        }

        if (preg_match('/^(\d+)\s*\/\s*(\d+)$/', $value, $m) === 1) {
            return (int)$m[1] <= (int)$m[2] ? new self((int)$m[1], (int)$m[2]) : null;
        }

        return ctype_digit($value) ? new self((int)$value, (int)$value) : null;
    }

    /**
     * The strength for one use.
     *
     * @param int $actorValue The acting item's value of the stat, used for `this`.
     */
    public function resolve(int $actorValue = 0): int {
        return $this->fromActor ? $actorValue : random_int($this->min, $this->max);
    }
}
