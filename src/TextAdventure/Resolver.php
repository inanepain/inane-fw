<?php

/**
 * Resolver
 *
 * Looks up what references in scripts mean: item first, then its type.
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

use Knot\TextAdventure\Model\Action;
use Knot\TextAdventure\Model\Game;
use Knot\TextAdventure\Model\Response;

final readonly class Resolver {
    public function __construct(private Game $game) {}

    /**
     * Properties of an item, falling back to its type's name and description.
     *
     * @return array<string, mixed>
     */
    public function entity(string $itemId): array {
        $item = $this->game->items[$itemId];
        $type = $this->game->types[$item->type];

        return $item->values + ['name' => $type->name, 'description' => $type->description];
    }

    /**
     * Properties of the character, falling back to its type's name and description.
     *
     * @param array<string, mixed> $values Character property values.
     *
     * @return array<string, mixed>
     */
    public function character(array $values): array {
        $type = $this->game->character === null ? null : ($this->game->types[$this->game->character->type] ?? null);

        return $type === null ? $values : $values + ['name' => $type->name, 'description' => $type->description];
    }

    /**
     * Display name of an item.
     */
    public function name(string $itemId): string {
        $entity = $this->entity($itemId);

        return (string)($entity['title'] ?? $entity['name']);
    }

    /**
     * Actions an item can take: its own replace those of its type.
     *
     * @return array<string, Action>
     */
    public function actions(string $itemId): array {
        $item = $this->game->items[$itemId];

        return $item->actions + $this->game->types[$item->type]->actions;
    }

    /**
     * Responses of an item: its own replace those of its type.
     *
     * @return array<string, Response>
     */
    public function responses(string $itemId): array {
        $item = $this->game->items[$itemId];

        return $item->responses + $this->game->types[$item->type]->responses;
    }

    /**
     * Whether the item's type lets it be picked up.
     */
    public function portable(string $itemId): bool {
        return $this->game->types[$this->game->items[$itemId]->type]->portable;
    }

    /**
     * Build the reference table for rendering a script.
     *
     * @param array<string, mixed>      $self   Character entity.
     * @param null|array<string, mixed> $subject Entity the script is about (`this`).
     * @param null|array<string, mixed> $target  Entity acted on.
     *
     * @return array<string, array<string, mixed>>
     */
    public function context(array $self, ?array $subject = null, ?array $target = null): array {
        $ids     = array_keys($this->game->items);
        $context = array_combine($ids, array_map($this->entity(...), $ids));

        $context['self'] = $self;

        if ($subject !== null) {
            $context['this'] = $subject;
        }

        if ($target !== null) {
            $context['target'] = $target;
        }

        return $context;
    }
}
