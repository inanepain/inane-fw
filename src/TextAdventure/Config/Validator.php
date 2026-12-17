<?php

/**
 * Validator
 *
 * Structural checks run on every game load.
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
use Knot\TextAdventure\Model\Game;

final class Validator {
    /** Config structure version this framework understands (major.minor). */
    public const string STRUCTURE_VERSION = '1.0';

    /** @var list<string> */
    public private(set) array $errors = [];

    /** @var list<string> */
    public private(set) array $warnings = [];

    /**
     * Check a game, collecting errors and warnings.
     *
     * @param Game $game Game to check.
     *
     * @return bool True when there are no errors.
     */
    public function validate(Game $game): bool {
        $this->errors = $this->warnings = [];

        $this->checkVersion($game);
        $this->checkLinks($game);

        // Route analysis needs a real start scene to walk from.
        if (!isset($game->scenes[$game->start])) {
            $this->errors[] = "Start scene '{$game->start}' does not exist.";
        } else {
            $this->checkRoutes($game);
        }

        $content = new ContentCheck();
        $content->check($game);

        $this->errors   = [...$this->errors, ...$content->errors];
        $this->warnings = [...$this->warnings, ...$content->warnings];

        return $this->errors === [];
    }

    /**
     * Whether a structure version is supported (major versions must match).
     *
     * @param string $version Version declared by the game.
     */
    public static function supports(string $version): bool {
        return strtok($version, '.') === strtok(self::STRUCTURE_VERSION, '.');
    }

    private function checkVersion(Game $game): void {
        if (!self::supports($game->structureVersion)) {
            $this->errors[] = "TextAdventureGameVersion '{$game->structureVersion}' is not supported, expected " . self::STRUCTURE_VERSION . '.x.';
        }
    }

    private function checkLinks(Game $game): void {
        // Scenes walked through by a transition have no outputs of their own.
        $walkways = [];

        foreach ($game->scenes as $scene) {
            foreach ($scene->links as $link) {
                if ($link->transition !== null) {
                    $walkways[$link->transition->scene] = true;
                }
            }
        }

        foreach ($game->scenes as $id => $scene) {
            foreach ($scene->links as $link) {
                $this->requireScene($game, $link->scene, "Scene '$id' choice '{$link->label}'");
            }

            if ($scene->redirect !== null) {
                $this->requireScene($game, $scene->redirect, "Scene '$id' time limit redirect");
            }

            if ($scene->rewind !== null) {
                $this->requireScene($game, $scene->rewind, "Scene '$id' rewind");
            }

            if ($scene->ending === Ending::Complete && $scene->links !== []) {
                $this->errors[] = "Scene '$id' is a complete ending but has outputs.";
            }

            if ($scene->ending === null && $scene->links === [] && !isset($walkways[$id])) {
                $this->warnings[] = "Scene '$id' has no outputs and no ending.";
            }
        }
    }

    private function requireScene(Game $game, string $target, string $where): void {
        if (!isset($game->scenes[$target])) {
            $this->errors[] = "$where points to unknown scene '$target'.";
        }
    }

    private function checkRoutes(Game $game): void {
        $graph     = new Graph($game->scenes);
        $reachable = $graph->reachableFrom($game->start);
        $completes = $graph->canComplete();

        // The game must be winnable from the start.
        if (!in_array($game->start, $completes, true)) {
            $this->errors[] = 'No completed ending can be reached from the start scene.';
        }

        foreach (array_diff(array_keys($game->scenes), $reachable) as $id) {
            $this->warnings[] = "Scene '$id' can not be reached from the start.";
        }

        foreach (array_diff($reachable, $completes) as $id) {
            $this->warnings[] = "Scene '$id' can never lead to a completed ending.";
        }
    }
}
