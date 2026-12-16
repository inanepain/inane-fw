<?php

/**
 * SaveException
 *
 * Raised when a save file can not be written, read or matched to the game.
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

class SaveException extends RuntimeException {}
