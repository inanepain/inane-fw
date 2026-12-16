<?php

/**
 * Response
 *
 * How a type or item reacts when an action is taken on it.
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

final readonly class Response {
    /**
     * @param null|string $onAction Action name that triggers the response.
     * @param null|string $from     Item or type id the action must come from, any when null.
     * @param null|int    $counter  Maximum number of uses, unlimited when null.
     * @param bool        $accepts  When false a `give` response refuses and the item stays with the giver.
     */
    public function __construct(
        public string $name,
        public string $script,
        public Target $target,
        public ?string $onAction = null,
        public ?string $from = null,
        public ?int $counter = null,
        public bool $accepts = true,
    ) {}
}
