<?php

/**
 * Stats
 *
 * Stat rules: maximums, regeneration, gating and damage.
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

use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Game;

final readonly class Stats {
    /** Owner id used for the player character. */
    public const string CHARACTER = '@character';

    public function __construct(private Game $game) {}

    /**
     * Stat values an owner starts with: its type's, replaced by its own.
     *
     * @param string $owner `@character` or an item id.
     *
     * @return array<string, int>
     */
    public function owned(string $owner): array {
        if ($owner === self::CHARACTER) {
            $character = $this->game->character;

            return $character === null ? [] : ($this->game->types[$character->type]->stats ?? []);
        }

        $item = $this->game->items[$owner];

        return $item->stats + $this->game->types[$item->type]->stats;
    }

    /**
     * Current values of everything an owner has, regeneration applied.
     *
     * @return array<string, int>
     */
    public function values(State $state, string $owner): array {
        $values = [];

        foreach ($this->owned($owner) as $id => $max) {
            $values[$id] = $this->settle($state, $owner, $id, $max);
        }

        return $values;
    }

    /**
     * One line per stat for the profile screen.
     *
     * @return list<string>
     */
    public function describe(State $state, string $owner): array {
        $lines = [];

        foreach ($this->owned($owner) as $id => $max) {
            $stat = $this->game->stats[$id];

            if ($stat->kind === StatKind::Fixed) {
                $lines[] = "{$stat->name}: $max";
                continue;
            }

            $line = "{$stat->name}: " . $this->settle($state, $owner, $id, $max) . "/$max";

            if ($stat->regenerates()) {
                $line .= " (+{$stat->regenAmount} every " . rtrim(rtrim(number_format($stat->regenMinutes, 2, '.', ''), '0'), '.') . ' min)';
            }

            $lines[] = $line;
        }

        return $lines;
    }

    /**
     * Run an action's stats against its target.
     *
     * Fixed stats are gates: each must be at least the target's value. Regenerative stats then wear the target down.
     * A target without a stat counts as having it at zero.
     *
     * @param null|string $targetId Item acted on, or null for the character.
     */
    public function apply(State $state, string $actorId, Action $action, ?string $targetId): StatResult {
        $owner  = $targetId ?? self::CHARACTER;
        $target = $this->owned($owner);

        foreach ($action->stats as $id => $amount) {
            if ($this->game->stats[$id]->kind === StatKind::Fixed && $amount->resolve($this->owned($actorId)[$id] ?? 0) < ($target[$id] ?? 0)) {
                return new StatResult(resisted: true);
            }
        }

        $damage   = [];
        $depleted = null;

        foreach ($action->stats as $id => $amount) {
            $stat = $this->game->stats[$id];

            if ($stat->kind !== StatKind::Regenerative) {
                continue;
            }

            $hit = $amount->resolve($this->owned($actorId)[$id] ?? 0);

            // A target without the stat has nothing to wear down: it simply gives way.
            if (!isset($target[$id])) {
                $depleted ??= $stat;
                continue;
            }

            $left = $this->settle($state, $owner, $id, $target[$id]) - $hit;

            $state->stats[$owner][$id] = ['value' => $left, 'at' => $state->stats[$owner][$id]['at'] ?? $state->elapsed];
            $damage[]                  = ['stat' => $stat, 'amount' => $hit, 'left' => max($left, 0)];

            if ($left <= 0) {
                $depleted ??= $stat;
            }
        }

        return new StatResult(damage: $damage, depleted: $depleted);
    }

    /**
     * Put an owner's worn-down stats back to their maximum.
     */
    public function restore(State $state, string $owner): void {
        unset($state->stats[$owner]);
    }

    /**
     * Apply the regeneration earned since a stat was last touched and return its current value.
     */
    private function settle(State $state, string $owner, string $id, int $max): int {
        $entry = $state->stats[$owner][$id] ?? null;
        $stat  = $this->game->stats[$id];

        if ($entry === null || $stat->kind !== StatKind::Regenerative) {
            return $max;
        }

        $value = $entry['value'];

        if ($stat->regenerates() && $value < $max) {
            $interval = $stat->regenMinutes * 60;
            $steps    = (int)floor(($state->elapsed - $entry['at']) / $interval);

            if ($steps > 0) {
                $value = min($max, $value + $steps * $stat->regenAmount);
                $entry = ['value' => $value, 'at' => $entry['at'] + $steps * $interval];
            }
        }

        // Fully recovered stats need no record.
        if ($value >= $max) {
            unset($state->stats[$owner][$id]);

            return $max;
        }

        $state->stats[$owner][$id] = $entry;

        return $value;
    }
}
