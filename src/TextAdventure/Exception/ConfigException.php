<?php

/**
 * ConfigException
 *
 * Raised when a game config is missing, malformed or invalid.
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

namespace Knot\TextAdventure\Exception;

use RuntimeException;

class ConfigException extends RuntimeException {
    /**
     * @param list<string> $errors Every problem found.
     */
    public function __construct(string $message, public readonly array $errors = []) {
        parent::__construct($errors === [] ? $message : $message . "\n - " . implode("\n - ", $errors));
    }
}
