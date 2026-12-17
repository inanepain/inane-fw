<?php

/**
 * SaveFile
 *
 * Stores and restores a play-through as JSON.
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

use JsonException;
use Knot\TextAdventure\Exception\SaveException;
use Knot\TextAdventure\Model\Game;

final readonly class SaveFile {
    private const int FORMAT = 1;

    public function __construct(public string $path) {}

    public function exists(): bool {
        return is_file($this->path);
    }

    /**
     * Write the state, tagged with the game it belongs to.
     *
     * @param Game  $game  Game being played.
     * @param State $state Progress to save.
     *
     * @throws SaveException If the file can not be written.
     */
    public function write(Game $game, State $state): void {
        $dir = dirname($this->path);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new SaveException("Save folder '$dir' could not be created.");
        }

        try {
            $json = json_encode([
                'format' => self::FORMAT,
                'game'   => ['name' => $game->name, 'version' => $game->version, 'structure' => $game->structureVersion],
                'state'  => $state->toArray(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new SaveException('Save data could not be encoded: ' . $e->getMessage(), previous: $e);
        }

        if (file_put_contents($this->path, $json . "\n", LOCK_EX) === false) {
            throw new SaveException("Save file '{$this->path}' could not be written.");
        }
    }

    /**
     * Read the state back, checking it matches the game.
     *
     * @param Game $game Game being played.
     *
     * @return State
     *
     * @throws SaveException If the file is missing, damaged, or from a different game or version.
     */
    public function read(Game $game): State {
        if (!$this->exists() || ($json = file_get_contents($this->path)) === false) {
            throw new SaveException("Save file '{$this->path}' could not be read.");
        }

        try {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new SaveException("Save file '{$this->path}' is damaged: " . $e->getMessage(), previous: $e);
        }

        if (!is_array($data) || ($data['format'] ?? null) !== self::FORMAT || !is_array($data['state'] ?? null)) {
            throw new SaveException("Save file '{$this->path}' is not a recognised save.");
        }

        $from = (array)($data['game'] ?? []);

        if (($from['name'] ?? null) !== $game->name || ($from['version'] ?? null) !== $game->version) {
            throw new SaveException("Save file '{$this->path}' belongs to a different game or version.");
        }

        $state = State::fromArray($data['state']);

        if (!isset($game->scenes[$state->scene])) {
            throw new SaveException("Save file refers to unknown scene '{$state->scene}'.");
        }

        foreach ($state->inventory as $itemId) {
            if (!isset($game->items[$itemId])) {
                throw new SaveException("Save file refers to unknown item '$itemId'.");
            }
        }

        if ($state->previous !== null && !isset($game->scenes[$state->previous])) {
            throw new SaveException("Save file refers to unknown previous scene '{$state->previous}'.");
        }

        if ($state->walk !== null) {
            foreach (['origin', 'destination', 'via'] as $key) {
                if (!isset($game->scenes[$state->walk[$key]])) {
                    throw new SaveException("Save file refers to unknown walk scene '{$state->walk[$key]}'.");
                }
            }

            if ($state->walk['before'] !== null && !isset($game->scenes[$state->walk['before']])) {
                throw new SaveException("Save file refers to unknown walk scene '{$state->walk['before']}'.");
            }

            if ($state->scene !== $state->walk['via']) {
                throw new SaveException('Save file has a walk that is not in its wallpaper scene.');
            }

            if ($state->walk['steps'] < 1 || $state->walk['step'] < 0 || $state->walk['step'] >= $state->walk['steps']) {
                throw new SaveException('Save file has an impossible walk position.');
            }
        }

        foreach ($state->destroyed as $itemId) {
            if (!isset($game->items[$itemId])) {
                throw new SaveException("Save file refers to unknown broken item '$itemId'.");
            }
        }

        foreach ($state->stats as $owner => $entries) {
            if ($owner !== Stats::CHARACTER && !isset($game->items[$owner])) {
                throw new SaveException("Save file has stats for unknown owner '$owner'.");
            }

            foreach (array_keys($entries) as $statId) {
                if (!isset($game->stats[$statId])) {
                    throw new SaveException("Save file refers to unknown stat '$statId'.");
                }
            }
        }

        foreach ($state->given as $itemId => $recipientId) {
            if (!isset($game->items[$itemId], $game->items[$recipientId])) {
                throw new SaveException("Save file records an unknown gift '$itemId' to '$recipientId'.");
            }
        }

        return $state;
    }
}
