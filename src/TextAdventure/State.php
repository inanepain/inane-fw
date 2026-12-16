<?php

/**
 * State
 *
 * Mutable progress of one play-through.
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

final class State {
    /** @var list<string> Item ids the player carries. */
    public array $inventory = [];

    /** @var array<string, int> Times each action or response has been used. */
    public array $counters = [];

    /**
     * @param array<string, mixed> $character Character property values.
     */
    public function __construct(
        public string $scene,
        public readonly array $character = [],
    ) {}

    public function has(string $itemId): bool {
        return in_array($itemId, $this->inventory, true);
    }

    public function take(string $itemId): void {
        $this->inventory[] = $itemId;
    }

    /**
     * Whether a counted thing may still be used.
     *
     * @param string   $key   Counter key.
     * @param null|int $limit Maximum uses, unlimited when null.
     */
    public function canUse(string $key, ?int $limit): bool {
        return $limit === null || ($this->counters[$key] ?? 0) < $limit;
    }

    public function markUsed(string $key): void {
        $this->counters[$key] = ($this->counters[$key] ?? 0) + 1;
    }
}
