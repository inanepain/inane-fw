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

    /** @var float Seconds of play over the whole game, never reset; regeneration runs on it. */
    public float $elapsed = 0.0;

    /** @var null|string Scene the player was in before the current one. */
    public ?string $previous = null;

    /** @var array<string, array<string, array{value: int, at: float}>> Worn-down stats by owner (`@character` or item id). */
    public array $stats = [];

    /** @var null|array{origin: string, before: null|string, destination: string, via: string, step: int, steps: int, label: string} Walk in progress. */
    public ?array $walk = null;

    /** @var list<string> Item ids that have been broken. */
    public array $destroyed = [];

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
     * Break an item: it is gone from the inventory and from play.
     */
    public function destroy(string $itemId): void {
        $this->inventory   = array_values(array_diff($this->inventory, [$itemId]));
        $this->destroyed[] = $itemId;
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
            'elapsed'   => $this->elapsed,
            'previous'  => $this->previous,
            'stats'     => $this->stats,
            'destroyed' => $this->destroyed,
            'walk'      => $this->walk,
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
        $state->elapsed   = (float)($data['elapsed'] ?? 0.0);
        $state->previous  = isset($data['previous']) ? (string)$data['previous'] : null;
        $walk        = is_array($data['walk'] ?? null) ? $data['walk'] : null;
        $state->walk = $walk === null ? null : [
            'origin'      => (string)($walk['origin'] ?? ''),
            // Saves from before this key existed keep the old behaviour: turning back leaves the origin as previous.
            'before'      => array_key_exists('before', $walk)
                ? ($walk['before'] === null ? null : (string)$walk['before'])
                : (string)($walk['origin'] ?? ''),
            'destination' => (string)($walk['destination'] ?? ''),
            'via'         => (string)($walk['via'] ?? ''),
            'step'        => (int)($walk['step'] ?? 0),
            'steps'       => (int)($walk['steps'] ?? 0),
            'label'       => (string)($walk['label'] ?? ''),
        ];
        $state->destroyed = array_values(array_map(strval(...), (array)($data['destroyed'] ?? [])));

        foreach ((array)($data['stats'] ?? []) as $owner => $entries) {
            foreach ((array)$entries as $id => $entry) {
                $state->stats[(string)$owner][(string)$id] = ['value' => (int)($entry['value'] ?? 0), 'at' => (float)($entry['at'] ?? 0.0)];
            }
        }

        return $state;
    }
}
