<?php

/**
 * Graph
 *
 * Reachability analysis over a game's scenes.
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

namespace Knot\TextAdventure\Config;

use Knot\TextAdventure\Ending;
use Knot\TextAdventure\Model\Scene;

final readonly class Graph {
    /**
     * @param array<string, Scene> $scenes Scenes keyed by id.
     */
    public function __construct(private array $scenes) {}

    /**
     * Scene ids reachable from the given scene by any route, including the start itself.
     *
     * @param string $from Scene id to start from.
     *
     * @return list<string>
     */
    public function reachableFrom(string $from): array {
        $seen  = [];
        $queue = [$from];

        while ($queue !== []) {
            $id = array_shift($queue);

            if (isset($seen[$id]) || !isset($this->scenes[$id])) {
                continue;
            }

            $seen[$id] = true;
            array_push($queue, ...$this->edges($this->scenes[$id]));
        }

        return array_keys($seen);
    }

    /**
     * Scene ids from which a completed ending can be reached.
     *
     * @return list<string>
     */
    public function canComplete(): array {
        $good = [];

        foreach ($this->scenes as $id => $scene) {
            if ($scene->ending === Ending::Complete) {
                $good[$id] = true;
            }
        }

        // Grow the set backwards until no scene is added.
        do {
            $changed = false;

            foreach ($this->scenes as $id => $scene) {
                if (!isset($good[$id]) && array_any($this->edges($scene), static fn (string $to): bool => isset($good[$to]))) {
                    $good[$id] = true;
                    $changed   = true;
                }
            }
        } while ($changed);

        return array_keys($good);
    }

    /**
     * Scene ids a scene can lead to: choices, time-out redirect and rewind.
     *
     * @return list<string>
     */
    private function edges(Scene $scene): array {
        $edges = array_map(static fn ($link): string => $link->scene, $scene->links);

        if ($scene->redirect !== null) {
            $edges[] = $scene->redirect;
        }

        if ($scene->rewind !== null) {
            $edges[] = $scene->rewind;
        }

        return $edges;
    }
}
