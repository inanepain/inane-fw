<?php

/**
 * GameLoader
 *
 * Reads a game config file, builds the model and validates it.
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

use JsonException;
use Knot\TextAdventure\Ending;
use Knot\TextAdventure\Exception\ConfigException;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Link;
use Knot\TextAdventure\Model\Scene;
use Knot\TextAdventure\OnComplete;
use Knot\TextAdventure\OnDead;
use ValueError;

final class GameLoader {
    /** @var list<string> Warnings from the last load. */
    public private(set) array $warnings = [];

    /**
     * Load and validate a game from a JSON file.
     *
     * @param string $file Path to the game config.
     *
     * @return Game
     *
     * @throws ConfigException If the file is unreadable, malformed or fails validation.
     */
    public function load(string $file): Game {
        if (!is_file($file) || ($json = file_get_contents($file)) === false) {
            throw new ConfigException("Game file '$file' could not be read.");
        }

        try {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new ConfigException("Game file '$file' is not valid JSON: " . $e->getMessage(), previous: $e);
        }

        if (!is_array($data)) {
            throw new ConfigException("Game file '$file' must contain a JSON object.");
        }

        $game      = $this->build($data);
        $validator = new Validator();

        if (!$validator->validate($game)) {
            throw new ConfigException("Game '{$game->name}' is invalid:", $validator->errors);
        }

        $this->warnings = $validator->warnings;

        return $game;
    }

    /**
     * @param array<string, mixed> $data Decoded config.
     *
     * @throws ConfigException If required sections or fields are missing or of the wrong kind.
     */
    private function build(array $data): Game {
        $errors = [];
        $g      = $data['game'] ?? null;

        if (!is_array($g)) {
            throw new ConfigException('Missing or invalid "game" section.');
        }

        foreach (['name', 'description', 'version', 'TextAdventureGameVersion', 'start'] as $key) {
            if (!isset($g[$key]) || !is_string($g[$key]) || $g[$key] === '') {
                $errors[] = "game.$key is required.";
            }
        }

        if (!isset($data['scenes']) || !is_array($data['scenes']) || $data['scenes'] === []) {
            $errors[] = '"scenes" section is required and must not be empty.';
        }

        if ($errors !== []) {
            throw new ConfigException('Game config is incomplete:', $errors);
        }

        try {
            $onComplete = OnComplete::from($g['onComplete'] ?? 'exit');
            $onDead     = OnDead::from($g['onDead'] ?? 'rewind');
        } catch (ValueError $e) {
            throw new ConfigException('Invalid game setting: ' . $e->getMessage(), previous: $e);
        }

        $scenes = [];

        foreach ($data['scenes'] as $id => $scene) {
            $scenes[(string)$id] = $this->buildScene((string)$id, (array)$scene);
        }

        return new Game(
            name: $g['name'],
            description: $g['description'],
            version: $g['version'],
            structureVersion: $g['TextAdventureGameVersion'],
            start: $g['start'],
            scenes: $scenes,
            intro: (string)($g['intro'] ?? ''),
            onComplete: $onComplete,
            onDead: $onDead,
            credits: (string)($g['credits'] ?? ''),
            types: (array)($data['types'] ?? []),
            items: (array)($data['items'] ?? []),
        );
    }

    /**
     * @param array<string, mixed> $s Raw scene.
     *
     * @throws ConfigException If the ending value is unknown.
     */
    private function buildScene(string $id, array $s): Scene {
        $ending = $s['ending'] ?? null;

        try {
            $ending = $ending === null ? null : Ending::from($ending);
        } catch (ValueError) {
            throw new ConfigException("Scene '$id' has unknown ending '$ending'.");
        }

        $links = array_map(
            static fn (array $o): Link => new Link((string)($o['scene'] ?? ''), (string)($o['label'] ?? ''), (array)($o['requires'] ?? [])),
            array_values((array)($s['outputs'] ?? [])),
        );

        $time = $s['limits']['time'] ?? null;

        return new Scene(
            id: $id,
            name: (string)($s['name'] ?? $id),
            description: (string)($s['description'] ?? ''),
            script: (string)($s['script'] ?? ''),
            links: $links,
            ending: $ending,
            rewind: $s['rewind'] ?? null,
            items: (array)($s['items'] ?? []),
            timeSeconds: isset($time['seconds']) ? (int)$time['seconds'] : null,
            redirect: $time['redirect'] ?? null,
        );
    }
}
