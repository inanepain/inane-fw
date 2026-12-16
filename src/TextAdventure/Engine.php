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
use Knot\TextAdventure\Exception\SaveException;
use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Property;
use Knot\TextAdventure\Model\Requirement;
use Knot\TextAdventure\Model\Response;
use Knot\TextAdventure\Model\Scene;

final class Engine {
    private readonly Resolver $resolver;

    private readonly Closure $clock;

    private State $state;

    private bool $describe = true;

    private bool $quit = false;

    /** Clock reading when the current scene was shown. */
    private float $enteredAt = 0.0;

    /**
     * @param null|Closure $clock Returns the time in seconds, defaults to the system clock.
     * @param null|SaveFile $save Where the player can save to and resume from.
     */
    public function __construct(
        private readonly Game $game,
        private readonly Input $input,
        private readonly Output $output,
        ?Closure $clock = null,
        private readonly ?SaveFile $save = null,
    ) {
        $this->resolver = new Resolver($game);
        $this->clock    = $clock ?? static fn (): float => microtime(true);
    }

    /**
     * Play until the game is completed, the player can not continue, or the player quits.
     *
     * @param bool $resume Continue from the save file instead of starting afresh.
     *
     * @return null|Ending How the game finished, null if the player quit.
     *
     * @throws SaveException If resuming and there is no usable save.
     */
    public function run(bool $resume = false): ?Ending {
        $this->describe = true;
        $this->quit     = false;

        if ($resume) {
            $this->state = ($this->save ?? throw new SaveException('Saving is not available.'))->read($this->game);
            $this->say('Resuming ' . $this->game->name . '.', Tone::Notice);
        } else {
            $this->state = new State($this->game->start, $this->createCharacter());

            if ($this->game->intro !== '') {
                $this->say($this->render($this->game->intro));
            }
        }

        while (!$this->quit) {
            $scene = $this->game->scenes[$this->state->scene];

            if ($this->describe) {
                $this->describeScene($scene);
                $this->describe  = false;
                $this->enteredAt = ($this->clock)();
            }

            if ($scene->ending === Ending::Complete) {
                if ($this->game->onComplete === OnComplete::Credits && $this->game->credits !== '') {
                    $this->say('');
                    $this->say($this->render($this->game->credits), Tone::Success);
                }

                return Ending::Complete;
            }

            if ($scene->ending === Ending::Dead || $scene->links === []) {
                if ($this->fail($scene)) {
                    return Ending::Dead;
                }

                continue;
            }

            $menu = $this->menu($scene);

            // Seconds left on the game and scene clocks; whichever runs out first limits the wait.
            $gameLeft  = $this->game->timeLimit === null ? null : $this->game->timeLimit - $this->state->playTime;
            $sceneLeft = $scene->timeSeconds === null ? null : $scene->timeSeconds - (($this->clock)() - $this->enteredAt);
            $limit     = $gameLeft === null || ($sceneLeft !== null && $sceneLeft < $gameLeft) ? $sceneLeft : $gameLeft;

            $asked = ($this->clock)();
            $pick  = $this->input->choose(array_column($menu, 0), $limit === null ? null : max($limit, 0.0));
            $now   = ($this->clock)();

            $this->state->playTime += $now - $asked;

            $timedOut = $pick === null;

            // Saving and quitting are not game moves, so the clocks do not apply to them.
            if ($timedOut || !($menu[$pick][2] ?? false)) {
                $gameOut = $this->game->timeLimit !== null
                    && ($this->state->playTime > $this->game->timeLimit || ($timedOut && $limit === $gameLeft));

                if ($gameOut) {
                    $this->say('');
                    $this->say('Time has run out.', Tone::Notice);

                    if ($this->fail($scene)) {
                        return Ending::Dead;
                    }

                    continue;
                }

                if ($scene->timeSeconds !== null && ($timedOut || $now - $this->enteredAt > $scene->timeSeconds)) {
                    $this->say('');
                    $this->say("Time's up!", Tone::Notice);

                    // Move on to the redirect scene, or start this one over.
                    $this->state->scene = $scene->redirect ?? $scene->id;
                    $this->describe     = true;
                    continue;
                }
            }

            if ($pick !== null) {
                $menu[$pick][1]();
            }
        }

        return null;
    }

    /**
     * The player can not continue: rewind, restart or give up as the game says.
     *
     * @return bool True when the game is over.
     */
    private function fail(Scene $scene): bool {
        $this->say('');
        $this->say('You can not continue.', Tone::Danger);

        if ($this->game->onDead === OnDead::Exit) {
            return true;
        }

        if ($this->game->onDead === OnDead::Restart) {
            $this->state = new State($this->game->start, $this->state->character);
        } else {
            $this->state->scene    = $scene->rewind ?? $this->game->start;
            $this->state->playTime = 0.0;
        }

        $this->describe = true;

        return false;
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
        $this->say($scene->name, Tone::Heading);
        $this->say($this->render($scene->script));

        if ($scene->ending !== null) {
            return;
        }

        if ($scene->timeSeconds !== null) {
            $this->say("You have {$scene->timeSeconds} seconds to decide.", Tone::Notice);
        }

        $this->autoActions($scene);

        $here = array_map($this->resolver->name(...), $this->present($scene));

        if ($here !== []) {
            $this->say('You see: ' . implode(', ', $here) . '.', Tone::Item);
        }

        if ($this->state->inventory !== []) {
            $this->say('You carry: ' . implode(', ', array_map($this->resolver->name(...), $this->state->inventory)) . '.', Tone::Item);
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
     * @return list<array{0: string, 1: Closure, 2?: bool}> Label, what happens when chosen, and whether it is a save or quit entry.
     */
    private function menu(Scene $scene): array {
        $menu = [];

        foreach ($scene->links as $link) {
            $missing = array_values(array_filter($link->requires, fn (Requirement $r): bool => !$this->state->meets($r)));

            if ($missing === []) {
                $menu[] = [$link->label, fn () => $this->go($link->scene)];
            } else {
                $needs  = implode(', ', array_map($this->describeNeed(...), $missing));
                $menu[] = ["{$link->label} [needs $needs]", fn () => $this->say("You need: $needs.", Tone::Notice)];
            }
        }

        foreach ($this->present($scene) as $id) {
            if ($this->resolver->portable($id)) {
                $menu[] = ['Take ' . $this->resolver->name($id), function () use ($id): void {
                    $this->state->take($id);
                    $this->say('You take the ' . $this->resolver->name($id) . '.', Tone::Item);
                }];
            }
        }

        foreach ($this->state->inventory as $id) {
            foreach ($this->resolver->actions($id) as $action) {
                array_push($menu, ...$this->actionEntries($scene, $id, $action));
            }
        }

        foreach ($this->state->inventory as $id) {
            foreach ($this->present($scene) as $recipient) {
                if (!$this->resolver->portable($recipient) && $this->matching($id, 'give', $recipient) !== []) {
                    $menu[] = ['Give ' . $this->resolver->name($id) . ' to ' . $this->resolver->name($recipient), fn () => $this->give($id, $recipient)];
                }
            }
        }

        if ($this->save !== null) {
            $menu[] = ['Save game', function (): void {
                $this->save->write($this->game, $this->state);
                $this->say('Game saved.', Tone::Success);
            }, true];
            $menu[] = ['Quit game', function (): void {
                $this->quit = true;
            }, true];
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
        return array_values(array_filter($scene->items, fn (string $id): bool => !$this->state->has($id) && !isset($this->state->given[$id])));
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
     * Responses the target has to an action that can still run.
     *
     * @param null|string $responderId Item that was acted on, or null for the character.
     *
     * @return list<Response>
     */
    private function matching(string $actorId, string $actionName, ?string $responderId): array {
        $character = $this->game->character;
        $responses = $responderId === null
            ? ($character === null ? [] : $this->game->types[$character->type]->responses)
            : $this->resolver->responses($responderId);

        $actorType = $this->game->items[$actorId]->type;
        $owner     = $responderId ?? '@character';

        return array_values(array_filter(
            $responses,
            fn (Response $r): bool => $r->onAction === $actionName
                && ($r->from === null || in_array($r->from, [$actorId, $actorType], true))
                && $this->state->canUse("$owner.{$r->name}", $r->counter),
        ));
    }

    /**
     * Run the responses the target has to an action.
     *
     * @param null|string $responderId Item that was acted on, or null for the character.
     *
     * @return list<Response> The responses that ran.
     */
    private function respond(string $actorId, string $actionName, ?string $responderId): array {
        $owner = $responderId ?? '@character';
        $fired = $this->matching($actorId, $actionName, $responderId);

        foreach ($fired as $response) {
            $this->state->markUsed("$owner.{$response->name}");

            $subject = $responderId === null ? $this->self() : $this->resolver->entity($responderId);
            $target  = $response->target->kind === TargetKind::Self ? $this->self() : $this->resolver->entity($actorId);

            $this->say($this->render($response->script, $subject, $target));
        }

        return $fired;
    }

    /**
     * Offer a carried item to someone; they keep it unless a response refuses.
     */
    private function give(string $itemId, string $recipientId): void {
        $this->say('You give the ' . $this->resolver->name($itemId) . ' to ' . $this->resolver->name($recipientId) . '.');

        $fired = $this->respond($itemId, 'give', $recipientId);

        if (!array_any($fired, static fn (Response $r): bool => !$r->accepts)) {
            $this->state->give($itemId, $recipientId);
        }
    }

    private function failureMessage(Requirement $requirement): string {
        if ($requirement->failure !== '') {
            return $this->render($requirement->failure);
        }

        $item = $this->resolver->name($requirement->item);

        return $requirement->givenTo === null
            ? "You need the $item."
            : "You have not given the $item to " . $this->resolver->name($requirement->givenTo) . '.';
    }

    private function describeNeed(Requirement $requirement): string {
        $item = $this->resolver->name($requirement->item);

        return $requirement->givenTo === null ? $item : "$item given to " . $this->resolver->name($requirement->givenTo);
    }

    /**
     * Move to a scene unless its item requirements are unmet.
     *
     * @return bool Whether the player moved.
     */
    private function go(string $sceneId): bool {
        $scene = $this->game->scenes[$sceneId];

        foreach ($scene->requires as $requirement) {
            if (!$this->state->meets($requirement)) {
                $this->say($this->failureMessage($requirement), Tone::Danger);

                return false;
            }
        }

        foreach ($scene->requires as $requirement) {
            if ($requirement->success !== '') {
                $this->say($this->render($requirement->success), Tone::Success);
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

    private function say(string $text, Tone $tone = Tone::Plain): void {
        $this->output->write($text, $tone);
    }
}
