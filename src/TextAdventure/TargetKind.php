<?php

/**
 * TargetKind
 *
 * What an action or response is aimed at.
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

enum TargetKind: string {
    case Self  = 'self';
    case Type  = 'type';
    case Scene = 'scene';
    case Item  = 'item';
}
