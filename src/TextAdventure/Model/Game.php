<?php

/**
 * Game
 *
 * A loaded and structurally valid game definition.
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

use Knot\TextAdventure\OnComplete;
use Knot\TextAdventure\OnDead;

final readonly class Game {
    /**
     * @param array<string, Scene>    $scenes Scenes keyed by id.
     * @param array<string, ItemType> $types  Types keyed by id.
     * @param array<string, Item>     $items  Items keyed by id.
     * @param array<string, Stat>     $stats  Stat definitions keyed by id.
     */
    public function __construct(
        public string $name,
        public string $description,
        public string $version,
        public string $structureVersion,
        public string $start,
        public array $scenes,
        public string $intro = '',
        public OnComplete $onComplete = OnComplete::Exit,
        public OnDead $onDead = OnDead::Rewind,
        public string $credits = '',
        public array $types = [],
        public array $items = [],
        public ?Character $character = null,
        public ?int $timeLimit = null,
        public array $stats = [],
    ) {}
}
