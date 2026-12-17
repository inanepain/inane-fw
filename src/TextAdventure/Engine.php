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
use Knot\TextAdventure\Model\Link;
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

    private readonly Stats $stats;

    /** Set when resuming, so the scene is shown again without its on-entry effects running a second time. */
    private bool $skipEntry = false;

    /** Set when the game has ended in the middle of a turn. */
    private ?Ending $over = null;

    /** Set when the character was lost this turn, so the rest of the scene is skipped. */
    private bool $lost = false;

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
        $this->stats    = new Stats($game);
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
        $this->over      = null;
        $this->lost      = false;
        $this->skipEntry = $resume;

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
            if ($this->over !== null) {
                return $this->over;
            }

            $this->lost = false;
            $scene      = $this->game->scenes[$this->state->scene];

            if ($this->describe) {
                // Cleared first: losing the character while the scene is shown asks for another description.
                $this->describe = false;
                $this->describeScene($scene);
                $this->skipEntry = false;
                $this->enteredAt = ($this->clock)();

                if ($this->lost) {
                    continue;
                }
            }

            if ($scene->ending === Ending::Complete) {
                if ($this->game->onComplete === OnComplete::Credits && $this->game->credits !== '') {
                    $this->say('');
                    $this->say($this->render($this->game->credits), Tone::Success);
                }

                return Ending::Complete;
            }

            if ($scene->ending === Ending::Dead || ($scene->links === [] && $this->state->walk === null)) {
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
            $this->state->elapsed  += $now - $asked;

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
                    if ($scene->redirect !== null) {
                        $this->state->previous = $this->state->walk['origin'] ?? $scene->id;
                        $this->state->walk     = null;
                    }

                    $this->state->scene = $scene->redirect ?? $scene->id;
                    $this->describe     = true;

                    // A walk goes on after a restart: hazards on the wallpaper scene act once, when it starts.
                    $this->skipEntry = $this->state->walk !== null;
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
     * @param null|string $to Scene to go back to when rewinding, the scene's own `rewind` by default.
     *
     * @return bool True when the game is over.
     */
    private function fail(Scene $scene, ?string $to = null): bool {
        $this->state->walk = null;

        $this->say('');
        $this->say('You can not continue.', Tone::Danger);

        if ($this->game->onDead === OnDead::Exit) {
            return true;
        }

        if ($this->game->onDead === OnDead::Restart) {
            $this->state = new State($this->game->start, $this->state->character);
        } else {
            $this->state->scene    = $to ?? $scene->rewind ?? $this->game->start;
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

        if (($walk = $this->state->walk) !== null) {
            $this->say($walk['step'] === 0 ? "It is {$walk['steps']} steps to the end." : "You are on step {$walk['step']} of {$walk['steps']}.", Tone::Notice);
        }

        if (!$this->skipEntry) {
            $this->autoActions($scene);
        }

        $this->skipEntry = false;

        if ($this->lost) {
            return;
        }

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
                    $this->act($id, $action, $this->self(), null);

                    if ($this->lost) {
                        return;
                    }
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

        $walk = $this->state->walk;

        if ($walk !== null) {
            // Walking: the only ways on are forwards or back.
            $menu[] = ["{$walk['label']} (step " . ($walk['step'] + 1) . " of {$walk['steps']})", $this->takeStep(...)];
            $menu[] = ['Turn back', $this->turnBack(...)];
        }

        foreach ($walk === null ? $scene->links : [] as $link) {
            $missing = array_values(array_filter($link->requires, fn (Requirement $r): bool => !$this->state->meets($r)));

            if ($missing === []) {
                $menu[] = [$link->label, $link->transition === null ? fn () => $this->go($link->scene) : fn () => $this->startWalk($link, $scene)];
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

        // Profile and game menus are not game moves, so the clocks do not apply to choosing them.
        $menu[] = ['Profile', fn () => $this->submenu([
            ['Inventory', $this->showInventory(...)],
            ['Character', $this->showCharacter(...)],
        ]), true];

        if ($this->save !== null) {
            $menu[] = ['Game menu', fn () => $this->submenu([
                ['Save game', function (): void {
                    $this->save->write($this->game, $this->state);
                    $this->say('Game saved.', Tone::Success);
                }],
                ['Quit game', function (): void {
                    $this->quit = true;
                }],
            ]), true];
        }

        return $menu;
    }

    /**
     * Show a list of entries with a Back option until the player goes back.
     *
     * @param list<array{0: string, 1: Closure}> $entries Label and what happens when chosen.
     */
    private function submenu(array $entries): void {
        while (!$this->quit) {
            $pick = $this->input->choose([...array_column($entries, 0), 'Back']);

            if ($pick === null || $pick >= count($entries)) {
                return;
            }

            $entries[$pick][1]();
        }
    }

    private function showInventory(): void {
        $this->say('');
        $this->say('Inventory', Tone::Heading);

        if ($this->state->inventory === []) {
            $this->say('You are carrying nothing.');

            return;
        }

        foreach ($this->state->inventory as $id) {
            $description = (string)($this->resolver->entity($id)['description'] ?? '');

            $this->say('- ' . $this->resolver->name($id) . ($description === '' ? '' : " ($description)"), Tone::Item);
        }
    }

    private function showCharacter(): void {
        $this->say('');
        $this->say('Character', Tone::Heading);

        $character = $this->game->character;

        if ($character === null) {
            $this->say('You are nobody in particular.');

            return;
        }

        foreach ($this->game->types[$character->type]->properties as $name => $property) {
            if (isset($this->state->character[$name])) {
                $this->say(ucfirst($name) . ': ' . $this->state->character[$name], Tone::Item);
            }
        }

        foreach ($this->stats->describe($this->state, Stats::CHARACTER) as $line) {
            $this->say($line, Tone::Item);
        }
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
                return [[$label, fn () => $this->act($id, $action, $this->self(), null)]];

            case TargetKind::Type:
                $entries = [];

                foreach ($this->candidates($scene, $id, (string)$ref) as $targetId) {
                    $entries[] = ["$label on " . $this->resolver->name($targetId), fn () => $this->act($id, $action, $this->resolver->entity($targetId), $targetId)];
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
        return array_values(array_filter(
            $scene->items,
            fn (string $id): bool => !$this->state->has($id) && !isset($this->state->given[$id]) && !in_array($id, $this->state->destroyed, true),
        ));
    }

    /**
     * Take an action: print it, apply its stats, run the target's responses, then deal with anything lost.
     *
     * @param array<string, mixed> $target   Entity the action is taken on.
     * @param null|string          $targetId Item acted on, or null for the character.
     */
    private function act(string $actorId, Action $action, array $target, ?string $targetId): void {
        $this->perform($actorId, $action, $target);

        $result = $action->stats === [] ? null : $this->stats->apply($this->state, $actorId, $action, $targetId);

        if ($result !== null) {
            $this->report($result, $actorId, $action, $target, $targetId);
        }

        $this->respond($actorId, $action->name, $targetId);

        if ($result?->depleted === null) {
            return;
        }

        if ($targetId === null) {
            $this->loseGame($result->depleted->name);

            return;
        }

        $this->state->destroy($targetId);
        $this->say(ucfirst($this->resolver->name($targetId)) . ' breaks.', Tone::Danger);
    }

    /**
     * Say what an action's stats did.
     *
     * @param array<string, mixed> $target Entity the action was taken on.
     */
    private function report(StatResult $result, string $actorId, Action $action, array $target, ?string $targetId): void {
        if ($result->resisted) {
            $this->say($this->render($action->resisted ?? '{{target}} is unaffected.', $this->resolver->entity($actorId), $target), Tone::Notice);

            return;
        }

        $who = $targetId === null ? 'You' : ucfirst($this->resolver->name($targetId));

        foreach ($result->damage as $hit) {
            $this->say($who . ($targetId === null ? ' lose ' : ' loses ') . "{$hit['amount']} {$hit['stat']->name} ({$hit['left']} left).", Tone::Danger);
        }
    }

    /**
     * A character stat ran out: the game is lost and the player goes back, fully recovered.
     */
    private function loseGame(string $statName): void {
        $this->say("Your $statName has run out.", Tone::Danger);

        $this->stats->restore($this->state, Stats::CHARACTER);
        $this->lost = true;

        if ($this->fail($this->game->scenes[$this->state->scene], $this->state->previous)) {
            $this->over = Ending::Dead;
        }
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
        if (!$this->entryCheck($this->game->scenes[$sceneId])) {
            return false;
        }

        $this->state->previous = $this->state->scene;
        $this->state->scene    = $sceneId;
        $this->state->walk     = null;
        $this->describe        = true;

        return true;
    }

    /**
     * Check a scene's item requirements, saying why entry is refused or what let the player in.
     *
     * @return bool Whether the player may enter.
     */
    private function entryCheck(Scene $scene): bool {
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

        return true;
    }

    /**
     * Set off down a long way: through the wallpaper scene one step at a time to the destination.
     *
     * Both the wallpaper scene and the destination are checked now, so the player is never refused after walking.
     */
    private function startWalk(Link $link, Scene $origin): void {
        $transition = $link->transition;

        if ($transition === null || !$this->entryCheck($this->game->scenes[$transition->scene]) || !$this->entryCheck($this->game->scenes[$link->scene])) {
            return;
        }

        $this->state->walk = [
            'origin'      => $origin->id,
            'before'      => $this->state->previous,
            'destination' => $link->scene,
            'via'         => $transition->scene,
            'step'        => 0,
            'steps'       => $transition->steps,
            'label'       => $link->label,
        ];

        $this->state->previous = $origin->id;
        $this->state->scene    = $transition->scene;
        $this->describe        = true;
    }

    /**
     * Take one step of a walk; the last step arrives at the destination.
     *
     * Every step passes through here, which is where per-step events would be rolled.
     */
    private function takeStep(): void {
        $walk = $this->state->walk;

        if ($walk === null) {
            return;
        }

        $walk['step']++;
        $this->state->walk = $walk;

        $scene = $this->game->scenes[$walk['via']];
        $this->say($this->render($scene->stepScripts[$walk['step'] - 1] ?? $scene->stepScript ?? 'You walk on ({{step}} of {{steps}}).'));

        if ($walk['step'] < $walk['steps']) {
            return;
        }

        $this->state->previous = $walk['origin'];
        $this->state->scene    = $walk['destination'];
        $this->state->walk     = null;
        $this->describe        = true;
    }

    /**
     * Give up a walk and go back to where it started.
     */
    private function turnBack(): void {
        $walk = $this->state->walk;

        if ($walk === null) {
            return;
        }

        $this->say('You turn back.');

        $this->state->scene    = $walk['origin'];
        $this->state->previous = $walk['before'];
        $this->state->walk     = null;
        $this->describe     = true;
    }

    /**
     * @return array<string, mixed>
     */
    private function self(): array {
        // Current stat values are available to scripts as {{self.life}} and so on.
        return $this->resolver->character($this->state->character + $this->stats->values($this->state, Stats::CHARACTER));
    }

    /**
     * @param null|array<string, mixed> $subject Entity for `this`.
     * @param null|array<string, mixed> $target  Entity for `target`.
     */
    private function render(string $text, ?array $subject = null, ?array $target = null): string {
        $context = $this->resolver->context($this->self(), $subject, $target);

        if (($walk = $this->state->walk) !== null) {
            $context['step']  = ['name' => $walk['step']];
            $context['steps'] = ['name' => $walk['steps']];
        }

        return Script::render($text, $context);
    }

    private function say(string $text, Tone $tone = Tone::Plain): void {
        $this->output->write($text, $tone);
    }
}
