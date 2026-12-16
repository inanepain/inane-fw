<?php

/**
 * SceneKind
 *
 * Role a scene plays in the game flow.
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

enum SceneKind: string {
    case Start  = 'start';
    case End    = 'end';
    case Normal = 'normal';
}
