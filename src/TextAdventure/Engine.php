<?php

/**
 * Engine
 *
 * Runs a loaded game: print the scene, take a choice, move on.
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

use Knot\TextAdventure\Model\Game;

final readonly class Engine {
    public function __construct(
        private Game $game,
        private Input $input,
        private Output $output,
    ) {}

    /**
     * Play until the game is completed or the player can not continue.
     *
     * @return Ending How the game finished.
     */
    public function run(): Ending {
        if ($this->game->intro !== '') {
            $this->output->write(Script::render($this->game->intro));
        }

        $id = $this->game->start;

        while (true) {
            $scene = $this->game->scenes[$id];

            $this->output->write('');
            $this->output->write(Script::render($scene->script));

            if ($scene->ending === Ending::Complete) {
                if ($this->game->onComplete === OnComplete::Credits && $this->game->credits !== '') {
                    $this->output->write('');
                    $this->output->write(Script::render($this->game->credits));
                }

                return Ending::Complete;
            }

            if ($scene->ending === Ending::Dead || $scene->links === []) {
                $this->output->write('');
                $this->output->write('You can not continue.');

                $next = match ($this->game->onDead) {
                    OnDead::Rewind  => $scene->rewind ?? $this->game->start,
                    OnDead::Restart => $this->game->start,
                    OnDead::Exit    => null,
                };

                if ($next === null) {
                    return Ending::Dead;
                }

                $id = $next;
                continue;
            }

            $choice = $this->input->choose(array_map(static fn ($l): string => $l->label, $scene->links));
            $id     = $scene->links[$choice]->scene;
        }
    }
}
