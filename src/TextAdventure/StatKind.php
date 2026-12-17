<?php

/**
 * StatKind
 *
 * Whether a stat stays put or is worn down and recovers.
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

enum StatKind: string {
    case Fixed        = 'fixed';
    case Regenerative = 'regenerative';

    /**
     * Read a kind from config, accepting the friendly aliases for a fixed stat.
     *
     * @param string $name Kind as written in the config.
     */
    public static function fromConfig(string $name): ?self {
        return match (strtolower($name)) {
            'fixed', 'static', 'permanent', 'trait', 'ability' => self::Fixed,
            'regenerative', 'regen'                            => self::Regenerative,
            default                                            => null,
        };
    }
}
