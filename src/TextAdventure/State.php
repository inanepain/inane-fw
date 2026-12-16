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

use Knot\TextAdventure\Model\Requirement;

final class State {
    /** @var list<string> Item ids the player carries. */
    public array $inventory = [];

    /** @var array<string, int> Times each action or response has been used. */
    public array $counters = [];

    /** @var array<string, string> Item id => id of whoever it was given to. */
    public array $given = [];

    /** @var float Seconds spent waiting on the player, counted against the game time limit. */
    public float $playTime = 0.0;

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
     * Hand a carried item over to someone, who keeps it.
     */
    public function give(string $itemId, string $recipientId): void {
        $this->inventory       = array_values(array_diff($this->inventory, [$itemId]));
        $this->given[$itemId] = $recipientId;
    }

    /**
     * Whether the player holds the item, or has given it to the person the requirement names.
     */
    public function meets(Requirement $requirement): bool {
        return $requirement->givenTo === null
            ? $this->has($requirement->item)
            : ($this->given[$requirement->item] ?? null) === $requirement->givenTo;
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

    /**
     * Plain data for saving.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array {
        return [
            'scene'     => $this->scene,
            'character' => $this->character,
            'inventory' => $this->inventory,
            'counters'  => $this->counters,
            'given'     => $this->given,
            'playTime'  => $this->playTime,
        ];
    }

    /**
     * Rebuild state from saved data.
     *
     * @param array<string, mixed> $data Output of toArray().
     */
    public static function fromArray(array $data): self {
        $state            = new self((string)($data['scene'] ?? ''), (array)($data['character'] ?? []));
        $state->inventory = array_values(array_map(strval(...), (array)($data['inventory'] ?? [])));
        $state->counters  = array_map(intval(...), (array)($data['counters'] ?? []));
        $state->given     = array_map(strval(...), (array)($data['given'] ?? []));
        $state->playTime  = (float)($data['playTime'] ?? 0.0);

        return $state;
    }
}
