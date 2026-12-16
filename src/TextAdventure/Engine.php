<?php

/**
 * Engine
 *
 * Runs a loaded game: print the scene, offer choices, items and actions, move on.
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

use Closure;
use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Property;
use Knot\TextAdventure\Model\Scene;

final class Engine {
    private readonly Resolver $resolver;

    private State $state;

    private bool $describe = true;

    public function __construct(
        private readonly Game $game,
        private readonly Input $input,
        private readonly Output $output,
    ) {
        $this->resolver = new Resolver($game);
    }

    /**
     * Play until the game is completed or the player can not continue.
     *
     * @return Ending How the game finished.
     */
    public function run(): Ending {
        $this->state    = new State($this->game->start, $this->createCharacter());
        $this->describe = true;

        if ($this->game->intro !== '') {
            $this->say($this->render($this->game->intro));
        }

        while (true) {
            $scene = $this->game->scenes[$this->state->scene];

            if ($this->describe) {
                $this->describeScene($scene);
                $this->describe = false;
            }

            if ($scene->ending === Ending::Complete) {
                if ($this->game->onComplete === OnComplete::Credits && $this->game->credits !== '') {
                    $this->say('');
                    $this->say($this->render($this->game->credits));
                }

                return Ending::Complete;
            }

            if ($scene->ending === Ending::Dead || $scene->links === []) {
                $this->say('');
                $this->say('You can not continue.');

                if ($this->game->onDead === OnDead::Exit) {
                    return Ending::Dead;
                }

                if ($this->game->onDead === OnDead::Restart) {
                    $this->state = new State($this->game->start, $this->state->character);
                } else {
                    $this->state->scene = $scene->rewind ?? $this->game->start;
                }

                $this->describe = true;
                continue;
            }

            $menu = $this->menu($scene);
            $pick = $this->input->choose(array_column($menu, 0));
            $menu[$pick][1]();
        }
    }

    /**
     * Ask for, or load, the character's property values.
     *
     * @return array<string, mixed>
     */
    private function createCharacter(): array {
        $character = $this->game->character;

        if ($character === null) {
            return [];
        }

        $values = $character->values;

        if ($character->create) {
            $type = $this->game->types[$character->type];

            foreach ($character->fields as $field) {
                $values[$field] = $this->prompt($type->properties[$field]);
            }
        }

        return $values;
    }

    private function prompt(Property $property): int|string {
        $label = $property->description === '' ? $property->name : "{$property->name} ({$property->description})";

        if (is_array($property->accepted)) {
            $this->say("Choose your $label:");

            return $property->accepted[$this->input->choose(array_map(strval(...), $property->accepted))];
        }

        while (true) {
            $answer  = $this->input->ask("Enter your $label:");
            $problem = $property->check($answer);

            if ($problem === null) {
                return $property->accepted === 'int' ? (int)$answer : $answer;
            }

            $this->say($problem);
        }
    }

    private function describeScene(Scene $scene): void {
        $this->say('');
        $this->say($this->render($scene->script));

        if ($scene->ending !== null) {
            return;
        }

        $this->autoActions($scene);

        $here = array_map($this->resolver->name(...), $this->present($scene));

        if ($here !== []) {
            $this->say('You see: ' . implode(', ', $here) . '.');
        }

        if ($this->state->inventory !== []) {
            $this->say('You carry: ' . implode(', ', array_map($this->resolver->name(...), $this->state->inventory)) . '.');
        }
    }

    /**
     * Things that can not be carried act on the character when the scene is entered.
     */
    private function autoActions(Scene $scene): void {
        $type = $this->game->character?->type;

        foreach ($this->present($scene) as $id) {
            if ($this->resolver->portable($id)) {
                continue;
            }

            foreach ($this->resolver->actions($id) as $action) {
                if ($action->target->kind === TargetKind::Type && $action->target->ref === $type && $this->state->canUse("$id.{$action->name}", $action->counter)) {
                    $this->perform($id, $action, $this->self());
                    $this->respond($id, $action->name, null);
                }
            }
        }
    }

    /**
     * Everything the player can do in the scene.
     *
     * @return list<array{0: string, 1: Closure}> Label and what happens when chosen.
     */
    private function menu(Scene $scene): array {
        $menu = [];

        foreach ($scene->links as $link) {
            $missing = array_values(array_filter($link->requires, fn (string $id): bool => !$this->state->has($id)));

            if ($missing === []) {
                $menu[] = [$link->label, fn () => $this->go($link->scene)];
            } else {
                $needs  = implode(', ', array_map($this->resolver->name(...), $missing));
                $menu[] = ["{$link->label} [needs $needs]", fn () => $this->say("You need: $needs.")];
            }
        }

        foreach ($this->present($scene) as $id) {
            if ($this->resolver->portable($id)) {
                $menu[] = ['Take ' . $this->resolver->name($id), function () use ($id): void {
                    $this->state->take($id);
                    $this->say('You take the ' . $this->resolver->name($id) . '.');
                }];
            }
        }

        foreach ($this->state->inventory as $id) {
            foreach ($this->resolver->actions($id) as $action) {
                array_push($menu, ...$this->actionEntries($scene, $id, $action));
            }
        }

        return $menu;
    }

    /**
     * Menu entries for one action of a carried item.
     *
     * @return list<array{0: string, 1: Closure}>
     */
    private function actionEntries(Scene $scene, string $id, Action $action): array {
        if (!$this->state->canUse("$id.{$action->name}", $action->counter)) {
            return [];
        }

        $label = ucfirst($action->name) . ' ' . $this->resolver->name($id);
        $ref   = $action->target->ref;

        switch ($action->target->kind) {
            case TargetKind::Self:
                return [[$label, function () use ($id, $action): void {
                    $this->perform($id, $action, $this->self());
                    $this->respond($id, $action->name, null);
                }]];

            case TargetKind::Type:
                $entries = [];

                foreach ($this->candidates($scene, $id, (string)$ref) as $targetId) {
                    $entries[] = ["$label on " . $this->resolver->name($targetId), function () use ($id, $action, $targetId): void {
                        $this->perform($id, $action, $this->resolver->entity($targetId));
                        $this->respond($id, $action->name, $targetId);
                    }];
                }

                return $entries;

            case TargetKind::Scene:
                // Only offered where the scene it opens is one of the exits.
                if (!array_any($scene->links, static fn ($link): bool => $link->scene === $ref)) {
                    return [];
                }

                $target = $this->game->scenes[$ref];

                return [["$label ({$target->name})", function () use ($id, $action, $target): void {
                    $this->perform($id, $action, ['name' => $target->name]);
                    $this->go($target->id);
                }]];

            default:
                return [];
        }
    }

    /**
     * Items of a type the player can aim an action at: those here and those carried.
     *
     * @return list<string>
     */
    private function candidates(Scene $scene, string $actorId, string $typeId): array {
        $ids = [...$this->present($scene), ...$this->state->inventory];

        return array_values(array_filter($ids, fn (string $id): bool => $id !== $actorId && $this->game->items[$id]->type === $typeId));
    }

    /**
     * Items in the scene that have not been picked up.
     *
     * @return list<string>
     */
    private function present(Scene $scene): array {
        return array_values(array_filter($scene->items, fn (string $id): bool => !$this->state->has($id)));
    }

    /**
     * Print an action's script and count its use.
     *
     * @param array<string, mixed> $target Entity the action is taken on.
     */
    private function perform(string $actorId, Action $action, array $target): void {
        $this->state->markUsed("$actorId.{$action->name}");
        $this->say($this->render($action->script, $this->resolver->entity($actorId), $target));
    }

    /**
     * Run the responses the target has to an action.
     *
     * @param null|string $responderId Item that was acted on, or null for the character.
     */
    private function respond(string $actorId, string $actionName, ?string $responderId): void {
        $character = $this->game->character;
        $responses = $responderId === null
            ? ($character === null ? [] : $this->game->types[$character->type]->responses)
            : $this->resolver->responses($responderId);

        $actorType = $this->game->items[$actorId]->type;
        $owner     = $responderId ?? '@character';

        foreach ($responses as $response) {
            if ($response->onAction !== $actionName || ($response->from !== null && !in_array($response->from, [$actorId, $actorType], true))) {
                continue;
            }

            if (!$this->state->canUse("$owner.{$response->name}", $response->counter)) {
                continue;
            }

            $this->state->markUsed("$owner.{$response->name}");

            $subject = $responderId === null ? $this->self() : $this->resolver->entity($responderId);
            $target  = $response->target->kind === TargetKind::Self ? $this->self() : $this->resolver->entity($actorId);

            $this->say($this->render($response->script, $subject, $target));
        }
    }

    /**
     * Move to a scene unless its item requirements are unmet.
     *
     * @return bool Whether the player moved.
     */
    private function go(string $sceneId): bool {
        $scene = $this->game->scenes[$sceneId];

        foreach ($scene->requires as $requirement) {
            if (!$this->state->has($requirement->item)) {
                $this->say($requirement->failure !== '' ? $this->render($requirement->failure) : 'You need the ' . $this->resolver->name($requirement->item) . '.');

                return false;
            }
        }

        foreach ($scene->requires as $requirement) {
            if ($requirement->success !== '') {
                $this->say($this->render($requirement->success));
            }
        }

        $this->state->scene = $sceneId;
        $this->describe     = true;

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    private function self(): array {
        return $this->resolver->character($this->state->character);
    }

    /**
     * @param null|array<string, mixed> $subject Entity for `this`.
     * @param null|array<string, mixed> $target  Entity for `target`.
     */
    private function render(string $text, ?array $subject = null, ?array $target = null): string {
        return Script::render($text, $this->resolver->context($this->self(), $subject, $target));
    }

    private function say(string $text): void {
        $this->output->write($text);
    }
}
