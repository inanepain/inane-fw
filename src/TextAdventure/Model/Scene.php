<?php

/**
 * Scene
 *
 * A single step of the game.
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

namespace Knot\TextAdventure\Model;

use Knot\TextAdventure\Ending;

final readonly class Scene {
    /**
     * @param list<string> $items Item ids present in the scene.
     * @param list<Link>   $links Outgoing choices.
     *
     * @param list<Requirement> $requires Items needed to enter the scene.
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public string $script,
        public array $links = [],
        public ?Ending $ending = null,
        public ?string $rewind = null,
        public array $items = [],
        public ?int $timeSeconds = null,
        public ?string $redirect = null,
        public array $requires = [],
        public array $stepScripts = [],
        public ?string $stepScript = null,
    ) {}
}
