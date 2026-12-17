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
use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Amount;
use Knot\TextAdventure\Model\Character;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Item;
use Knot\TextAdventure\Model\ItemType;
use Knot\TextAdventure\Model\Link;
use Knot\TextAdventure\Model\Property;
use Knot\TextAdventure\Model\Requirement;
use Knot\TextAdventure\Model\Response;
use Knot\TextAdventure\Model\Scene;
use Knot\TextAdventure\Model\Stat;
use Knot\TextAdventure\Model\Target;
use Knot\TextAdventure\Model\Transition;
use Knot\TextAdventure\OnComplete;
use Knot\TextAdventure\OnDead;
use Knot\TextAdventure\StatKind;
use Knot\TextAdventure\TargetKind;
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

        $types = [];

        foreach ((array)($data['types'] ?? []) as $id => $type) {
            $types[(string)$id] = $this->buildType((string)$id, (array)$type);
        }

        $items = [];

        foreach ((array)($data['items'] ?? []) as $id => $item) {
            $items[(string)$id] = $this->buildItem((string)$id, (array)$item);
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
            types: $types,
            items: $items,
            character: isset($data['character']) ? $this->buildCharacter((array)$data['character']) : null,
            timeLimit: isset($g['timeLimit']) ? (int)$g['timeLimit'] : null,
            stats: $this->buildStats((array)($data['stats'] ?? [])),
        );
    }

    /**
     * @param array<string, mixed> $raw Raw stat definitions by id.
     *
     * @return array<string, Stat>
     *
     * @throws ConfigException If a kind or regen setting is invalid.
     */
    private function buildStats(array $raw): array {
        $stats = [];

        foreach ($raw as $id => $s) {
            $s    = (array)$s;
            $kind = StatKind::fromConfig((string)($s['kind'] ?? 'fixed'));

            if ($kind === null) {
                throw new ConfigException("Stat '$id' has unknown kind '{$s['kind']}'.");
            }

            [$amount, $minutes] = $this->buildRegen((string)$id, $s['regen'] ?? null);

            $stats[(string)$id] = new Stat((string)$id, (string)($s['name'] ?? $id), $kind, $amount, $minutes);
        }

        return $stats;
    }

    /**
     * Regen is "x/y" (x points every y minutes) or { "amount": x, "minutes": y }.
     *
     * @return array{0: int, 1: float} Points and minutes, zero when there is no regen.
     *
     * @throws ConfigException If the setting is malformed.
     */
    private function buildRegen(string $id, mixed $regen): array {
        if ($regen === null) {
            return [0, 0.0];
        }

        if (is_array($regen) && isset($regen['amount'], $regen['minutes']) && is_numeric($regen['amount']) && is_numeric($regen['minutes'])) {
            return [(int)$regen['amount'], (float)$regen['minutes']];
        }

        if (is_string($regen) && preg_match('/^(\d+)\s*\/\s*(\d+(?:\.\d+)?)$/', trim($regen), $m) === 1) {
            return [(int)$m[1], (float)$m[2]];
        }

        throw new ConfigException("Stat '$id' regen must be \"amount/minutes\" or an object with amount and minutes.");
    }

    /**
     * @param array<string, mixed> $raw Raw stat values by stat id.
     *
     * @return array<string, int>
     *
     * @throws ConfigException If a value is not a whole number.
     */
    private function buildStatValues(string $owner, array $raw): array {
        $values = [];

        foreach ($raw as $id => $value) {
            if (!is_int($value) && !(is_string($value) && ctype_digit($value))) {
                throw new ConfigException("The $owner has an invalid value for stat '$id'; it must be a whole number.");
            }

            $values[(string)$id] = (int)$value;
        }

        return $values;
    }

    /**
     * @param array<string, mixed> $c Raw character section.
     */
    private function buildCharacter(array $c): Character {
        return new Character(
            type: (string)($c['type'] ?? ''),
            create: (bool)($c['create'] ?? false),
            fields: array_map(strval(...), array_values((array)($c['fields'] ?? []))),
            values: (array)($c['values'] ?? []),
        );
    }

    /**
     * @param array<string, mixed> $t Raw type.
     *
     * @throws ConfigException If an action or response is malformed.
     */
    private function buildType(string $id, array $t): ItemType {
        $properties = [];

        foreach ((array)($t['properties'] ?? []) as $name => $p) {
            $p        = (array)$p;
            $accepted = $p['accepted'] ?? null;

            $properties[(string)$name] = new Property(
                name: (string)$name,
                description: (string)($p['description'] ?? ''),
                accepted: is_array($accepted) || is_string($accepted) ? $accepted : null,
                validation: isset($p['validation']) ? (string)$p['validation'] : null,
            );
        }

        return new ItemType(
            id: $id,
            name: (string)($t['name'] ?? $id),
            description: (string)($t['description'] ?? ''),
            properties: $properties,
            actions: $this->buildActions("type '$id'", (array)($t['actions'] ?? [])),
            responses: $this->buildResponses("type '$id'", (array)($t['responses'] ?? [])),
            portable: (bool)($t['portable'] ?? true),
            stats: $this->buildStatValues("type '$id'", (array)($t['stats'] ?? [])),
        );
    }

    /**
     * @param array<string, mixed> $i Raw item.
     *
     * @throws ConfigException If an action or response is malformed.
     */
    private function buildItem(string $id, array $i): Item {
        return new Item(
            id: $id,
            type: (string)($i['type'] ?? ''),
            values: array_diff_key($i, ['type' => 1, 'actions' => 1, 'responses' => 1, 'stats' => 1]),
            actions: $this->buildActions("item '$id'", (array)($i['actions'] ?? [])),
            responses: $this->buildResponses("item '$id'", (array)($i['responses'] ?? [])),
            stats: $this->buildStatValues("item '$id'", (array)($i['stats'] ?? [])),
        );
    }

    /**
     * @param array<string, mixed> $raw Raw actions by name.
     *
     * @return array<string, Action>
     *
     * @throws ConfigException If a target kind is unknown.
     */
    private function buildActions(string $owner, array $raw): array {
        $actions = [];

        foreach ($raw as $name => $a) {
            $a      = (array)$a;
            $amount = [];

            foreach ((array)($a['stats'] ?? []) as $statId => $value) {
                $amount[(string)$statId] = Amount::parse($value)
                    ?? throw new ConfigException("The $owner action '$name' has an invalid amount for stat '$statId'; use a number, \"min/max\" or \"this\".");
            }

            $actions[(string)$name] = new Action(
                name: (string)$name,
                script: (string)($a['script'] ?? ''),
                target: $this->buildTarget("$owner action '$name'", (array)($a['target'] ?? []), TargetKind::Self),
                counter: isset($a['limits']['counter']) ? (int)$a['limits']['counter'] : null,
                stats: $amount,
                resisted: isset($a['resisted']) ? (string)$a['resisted'] : null,
            );
        }

        return $actions;
    }

    /**
     * @param array<string, mixed> $raw Raw responses by name.
     *
     * @return array<string, Response>
     *
     * @throws ConfigException If a target kind is unknown.
     */
    private function buildResponses(string $owner, array $raw): array {
        $responses = [];

        foreach ($raw as $name => $r) {
            $r  = (array)$r;
            $on = (array)($r['on'] ?? []);

            $responses[(string)$name] = new Response(
                name: (string)$name,
                script: (string)($r['script'] ?? ''),
                target: $this->buildTarget("$owner response '$name'", (array)($r['target'] ?? []), TargetKind::Item),
                onAction: isset($on['action']) ? (string)$on['action'] : null,
                from: isset($on['from']) ? (string)$on['from'] : null,
                counter: isset($r['limits']['counter']) ? (int)$r['limits']['counter'] : null,
                accepts: (bool)($r['accepts'] ?? true),
            );
        }

        return $responses;
    }

    /**
     * @param array<string, mixed> $t Raw target.
     *
     * @throws ConfigException If the kind is unknown.
     */
    private function buildTarget(string $where, array $t, TargetKind $default): Target {
        $kind = isset($t['kind']) ? TargetKind::tryFrom((string)$t['kind']) : $default;

        if ($kind === null) {
            throw new ConfigException("The $where has unknown target kind '{$t['kind']}'.");
        }

        return new Target($kind, isset($t['ref']) ? (string)$t['ref'] : null);
    }

    /**
     * @param mixed $t Raw transition: scene and steps.
     */
    private function buildTransition(mixed $t): ?Transition {
        if (!is_array($t)) {
            return null;
        }

        return new Transition((string)($t['scene'] ?? ''), (int)($t['steps'] ?? 0));
    }

    /**
     * A bare string is an item that must be held.
     *
     * @param array<string, mixed>|string $r Raw requirement.
     */
    private function buildRequirement(array|string $r): Requirement {
        if (is_string($r)) {
            return new Requirement($r);
        }

        return new Requirement(
            item: (string)($r['item'] ?? ''),
            success: (string)($r['success'] ?? ''),
            failure: (string)($r['failure'] ?? ''),
            givenTo: isset($r['givenTo']) ? (string)$r['givenTo'] : null,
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
            fn (array $o): Link => new Link((string)($o['scene'] ?? ''), (string)($o['label'] ?? ''), array_map($this->buildRequirement(...), array_values((array)($o['requires'] ?? []))), $this->buildTransition($o['transition'] ?? null)),
            array_values((array)($s['outputs'] ?? [])),
        );

        $requires = array_map($this->buildRequirement(...), array_values((array)($s['limits']['requires'] ?? [])));

        $time = $s['limits']['time'] ?? null;

        return new Scene(
            id: $id,
            name: (string)($s['name'] ?? $id),
            description: (string)($s['description'] ?? ''),
            script: (string)($s['script'] ?? ''),
            links: $links,
            ending: $ending,
            rewind: $s['rewind'] ?? null,
            items: array_map(strval(...), array_values((array)($s['items'] ?? []))),
            timeSeconds: isset($time['seconds']) ? (int)$time['seconds'] : null,
            redirect: $time['redirect'] ?? null,
            requires: $requires,
            stepScripts: array_map(strval(...), array_values((array)($s['stepScripts'] ?? []))),
            stepScript: isset($s['stepScript']) ? (string)$s['stepScript'] : null,
        );
    }
}
