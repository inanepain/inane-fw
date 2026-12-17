<?php

/**
 * ContentCheck
 *
 * Checks types, items, requirements and script references.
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

use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Target;
use Knot\TextAdventure\StatKind;
use Knot\TextAdventure\TargetKind;

final class ContentCheck {
    private const array SPECIAL = ['self', 'this', 'target', 'step', 'steps'];

    private const array COMMON = ['name', 'title', 'description'];

    /** @var list<string> */
    public private(set) array $errors = [];

    /** @var list<string> */
    public private(set) array $warnings = [];

    /**
     * Run every content check on a game.
     */
    public function check(Game $game): void {
        $this->errors = $this->warnings = [];

        $this->checkTypes($game);
        $this->checkItems($game);
        $this->checkStats($game);
        $this->checkCharacter($game);
        $this->checkScenes($game);
        $this->checkTransitions($game);
        $this->checkScripts($game);
    }

    private function checkTypes(Game $game): void {
        foreach ($game->types as $id => $type) {
            foreach ($type->properties as $name => $property) {
                if (is_string($property->accepted) && !in_array($property->accepted, ['string', 'int'], true)) {
                    $this->errors[] = "Type '$id' property '$name' accepted must be a list, 'string' or 'int'.";
                }

                if ($property->validation !== null && @preg_match($property->validation, '') === false) {
                    $this->errors[] = "Type '$id' property '$name' has an invalid validation pattern.";
                }
            }

            foreach ($type->actions as $name => $action) {
                $this->checkTarget($game, $action->target, "Type '$id' action '$name'");
                $this->checkBuiltIn($name, "Type '$id'");
            }

            foreach ($type->responses as $name => $response) {
                $this->checkTarget($game, $response->target, "Type '$id' response '$name'");
                $this->checkAccepts($response->accepts, $response->onAction, "Type '$id' response '$name'");

                if ($response->onAction === null) {
                    $this->warnings[] = "Type '$id' response '$name' has no 'on.action' and will never run.";
                }
            }
        }
    }

    private function checkStats(Game $game): void {
        foreach ($game->stats as $id => $stat) {
            if ($stat->kind === StatKind::Regenerative && !$stat->regenerates()) {
                $this->warnings[] = "Stat '$id' is regenerative but has no regen, so it never recovers.";
            } elseif ($stat->kind === StatKind::Fixed && $stat->regenAmount > 0) {
                $this->warnings[] = "Stat '$id' is fixed, so its regen is ignored.";
            }
        }

        foreach ($game->types as $id => $type) {
            $this->checkStatValues($game, $type->stats, "Type '$id'");

            foreach ($type->actions as $name => $action) {
                // Items of the type may supply the value an action takes from `this`.
                $this->checkActionStats($game, $action, "Type '$id' action '$name'", $type->stats, false);
            }
        }

        foreach ($game->items as $id => $item) {
            $this->checkStatValues($game, $item->stats, "Item '$id'");

            foreach ($item->actions as $name => $action) {
                $this->checkActionStats($game, $action, "Item '$id' action '$name'", $item->stats + ($game->types[$item->type]->stats ?? []), true);
            }
        }
    }

    /**
     * @param array<string, int> $values Stat values given to a type or item.
     */
    private function checkStatValues(Game $game, array $values, string $where): void {
        foreach ($values as $id => $value) {
            if (!isset($game->stats[$id])) {
                $this->errors[] = "$where uses unknown stat '$id'.";
            } elseif ($game->stats[$id]->kind === StatKind::Regenerative && $value <= 0) {
                $this->errors[] = "$where gives regenerative stat '$id' a value of $value; it must be above zero.";
            }
        }
    }

    /**
     * @param array<string, int> $owned  Stats the acting item has.
     * @param bool               $strict Whether a `this` amount the owner can not supply is an error rather than a warning.
     */
    private function checkActionStats(Game $game, Action $action, string $where, array $owned, bool $strict): void {
        foreach ($action->stats as $id => $amount) {
            if (!isset($game->stats[$id])) {
                $this->errors[] = "$where uses unknown stat '$id'.";
                continue;
            }

            if ($amount->fromActor && !isset($owned[$id])) {
                $message = "$where takes '$id' from the acting item with 'this', but it has no such stat.";

                if ($strict) {
                    $this->errors[] = $message;
                } else {
                    $this->warnings[] = $message;
                }
            }

            if ($game->stats[$id]->kind === StatKind::Regenerative && !$amount->fromActor && $amount->max <= 0) {
                $this->warnings[] = "$where deals no damage to '$id'.";
            }
        }

        if ($action->stats !== [] && $action->target->kind === TargetKind::Scene) {
            $this->warnings[] = "$where has stats, but actions that move to a scene ignore them.";
        }
    }

    private function checkBuiltIn(string $action, string $owner): void {
        if ($action === 'give') {
            $this->warnings[] = "$owner defines an action 'give', but giving is built in; define responses to 'give' instead.";
        }
    }

    private function checkAccepts(bool $accepts, ?string $onAction, string $where): void {
        if (!$accepts && $onAction !== 'give') {
            $this->warnings[] = "$where sets accepts: false, which only matters for responses to 'give'.";
        }
    }

    private function checkTarget(Game $game, Target $target, string $where): void {
        if ($target->kind === TargetKind::Type) {
            if ($target->ref === null || !isset($game->types[$target->ref])) {
                $this->errors[] = "$where targets unknown type '{$target->ref}'.";
            }
        } elseif ($target->kind === TargetKind::Scene) {
            if ($target->ref === null || !isset($game->scenes[$target->ref])) {
                $this->errors[] = "$where targets unknown scene '{$target->ref}'.";
            }
        }
    }

    private function checkItems(Game $game): void {
        foreach ($game->items as $id => $item) {
            $type = $game->types[$item->type] ?? null;

            if ($type === null) {
                $this->errors[] = "Item '$id' has unknown type '{$item->type}'.";
                continue;
            }

            foreach ($item->values as $name => $value) {
                $property = $type->properties[$name] ?? null;

                if ($property === null) {
                    if (!in_array($name, self::COMMON, true)) {
                        $this->warnings[] = "Item '$id' sets '$name', which type '{$item->type}' does not define.";
                    }

                    continue;
                }

                if (($problem = $property->check($value)) !== null) {
                    $this->errors[] = "Item '$id': $problem";
                }
            }

            foreach ($item->actions as $name => $action) {
                $this->checkTarget($game, $action->target, "Item '$id' action '$name'");
                $this->checkBuiltIn($name, "Item '$id'");
            }

            foreach ($item->responses as $name => $response) {
                $this->checkTarget($game, $response->target, "Item '$id' response '$name'");
                $this->checkAccepts($response->accepts, $response->onAction, "Item '$id' response '$name'");
            }
        }
    }

    private function checkCharacter(Game $game): void {
        $character = $game->character;

        if ($character === null) {
            return;
        }

        $type = $game->types[$character->type] ?? null;

        if ($type === null) {
            $this->errors[] = "Character has unknown type '{$character->type}'.";
            return;
        }

        foreach ($character->fields as $field) {
            if (!isset($type->properties[$field])) {
                $this->errors[] = "Character field '$field' is not a property of type '{$character->type}'.";
            }
        }

        foreach ($character->values as $name => $value) {
            if (isset($type->properties[$name]) && ($problem = $type->properties[$name]->check($value)) !== null) {
                $this->errors[] = "Character: $problem";
            }
        }
    }

    private function checkTransitions(Game $game): void {
        foreach ($game->scenes as $id => $scene) {
            foreach ($scene->links as $link) {
                $walk = $link->transition;

                if ($walk === null) {
                    continue;
                }

                if (!isset($game->scenes[$walk->scene])) {
                    $this->errors[] = "Scene '$id' walk to '{$link->scene}' uses unknown scene '{$walk->scene}'.";
                } elseif ($game->scenes[$walk->scene]->ending !== null) {
                    $this->errors[] = "Scene '$id' walk to '{$link->scene}' passes through '{$walk->scene}', which is an ending, so it can not be walked through.";
                }

                if ($walk->steps < 1) {
                    $this->errors[] = "Scene '$id' walk to '{$link->scene}' must take at least 1 step.";
                }
            }
        }
    }

    private function checkScenes(Game $game): void {
        $supplied = array_merge(...array_map(static fn ($scene): array => $scene->items, array_values($game->scenes)));

        if (($game->scenes[$game->start] ?? null)?->requires) {
            $this->errors[] = 'The start scene can not have item requirements.';
        }

        if ($game->timeLimit !== null && $game->timeLimit <= 0) {
            $this->errors[] = 'game.timeLimit must be a positive number of seconds.';
        }

        foreach ($game->scenes as $id => $scene) {
            if ($scene->timeSeconds !== null && $scene->timeSeconds <= 0) {
                $this->errors[] = "Scene '$id' time limit must be a positive number of seconds.";
            }

            foreach ($scene->items as $itemId) {
                if (!isset($game->items[$itemId])) {
                    $this->errors[] = "Scene '$id' lists unknown item '$itemId'.";
                }
            }

            $needed = [...$scene->requires, ...array_merge(...array_map(static fn ($l): array => $l->requires, $scene->links))];

            foreach ($needed as $requirement) {
                $itemId = $requirement->item;

                if (!isset($game->items[$itemId])) {
                    $this->errors[] = "Scene '$id' requires unknown item '$itemId'.";
                } elseif (!in_array($itemId, $supplied, true) && !in_array($warning = "Scene '$id' requires '$itemId', which is not found in any scene.", $this->warnings, true)) {
                    $this->warnings[] = $warning;
                }

                $to = $requirement->givenTo;

                if ($to !== null && !isset($game->items[$to])) {
                    $this->errors[] = "Scene '$id' requires '$itemId' given to unknown item '$to'.";
                } elseif ($to !== null && $game->types[$game->items[$to]->type]?->portable) {
                    $this->errors[] = "Scene '$id' requires '$itemId' given to '$to', which can not receive items (it must be non-portable).";
                }
            }
        }
    }

    private function checkScripts(Game $game): void {
        $scripts = ['intro' => $game->intro, 'credits' => $game->credits];

        foreach ($game->scenes as $id => $scene) {
            $scripts["scene '$id'"] = $scene->script;
            $scripts["scene '$id' step"] = $scene->stepScript ?? '';

            foreach ($scene->stepScripts as $n => $line) {
                $scripts["scene '$id' step " . ($n + 1)] = $line;
            }
        }

        foreach ($game->types as $id => $type) {
            foreach ([...$type->actions, ...$type->responses] as $name => $thing) {
                $scripts["type '$id' '$name'"] = $thing->script;
            }
        }

        foreach ($game->items as $id => $item) {
            foreach ([...$item->actions, ...$item->responses] as $name => $thing) {
                $scripts["item '$id' '$name'"] = $thing->script;
            }
        }

        foreach ($scripts as $where => $text) {
            preg_match_all('/\{\{\s*([\w-]+)(?:\.([\w-]+))?\s*\}\}/', $text, $matches, PREG_SET_ORDER);

            foreach ($matches as $m) {
                $this->checkReference($game, $where, $m[1], $m[2] ?? null);
            }
        }
    }

    private function checkReference(Game $game, string $where, string $ref, ?string $prop): void {
        if ($ref === 'self') {
            $type = $game->character === null ? null : ($game->types[$game->character->type] ?? null);

            if ($game->character === null) {
                $this->errors[] = "Script in $where uses {{self}} but the game has no character.";
            } elseif ($prop !== null && $type !== null && !isset($type->properties[$prop]) && !isset($type->stats[$prop]) && !in_array($prop, self::COMMON, true)) {
                $this->errors[] = "Script in $where uses {{self.$prop}} but the character type has no '$prop'.";
            }

            return;
        }

        if (in_array($ref, self::SPECIAL, true)) {
            return;
        }

        $item = $game->items[$ref] ?? null;

        if ($item === null) {
            $this->errors[] = "Script in $where uses unknown reference {{{$ref}}}.";
        } elseif ($prop !== null && !array_key_exists($prop, $item->values) && !isset($game->types[$item->type]?->properties[$prop]) && !in_array($prop, self::COMMON, true)) {
            $this->errors[] = "Script in $where uses {{{$ref}.$prop}} but '$ref' has no '$prop'.";
        }
    }
}
