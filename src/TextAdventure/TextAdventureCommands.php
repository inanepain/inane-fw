<?php

/**
 * TextAdventureCommands
 *
 * Inane Library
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

use Inane\Console\Command\Argument;
use Inane\Console\Command\Command;
use Knot\TextAdventure\Config\GameLoader;
use Knot\TextAdventure\Exception\ConfigException;

class TextAdventureCommands {
    /**
     * Play a text adventure.
     *
     * @param string $file Game config file (JSON).
     *
     * @return int Exit code, 0 when the game was completed.
     *
     * @throws ConfigException If the game config is invalid.
     */
    #[Command('adventure:play', 'Play a text adventure', ['ap'])]
    public function play(
        #[Argument('Game config file', required: true)]
        string $file,
    ): int {
        $game = new GameLoader()->load($file);
        $io   = new ConsoleIo();

        $io->write("{$game->name} v{$game->version}");
        $io->write($game->description);

        return new Engine($game, $io, $io)->run() === Ending::Complete ? 0 : 1;
    }

    /**
     * Validate a text adventure config.
     *
     * @param string $file Game config file (JSON).
     *
     * @return int Exit code, 0 when valid.
     *
     * @throws ConfigException If the game config is invalid.
     */
    #[Command('adventure:validate', 'Validate a text adventure config', ['av'])]
    public function validate(
        #[Argument('Game config file', required: true)]
        string $file,
    ): int {
        $loader = new GameLoader();
        $game   = $loader->load($file);

        foreach ($loader->warnings as $warning) {
            echo "warning: $warning", PHP_EOL;
        }

        echo "{$game->name} is valid.", PHP_EOL;

        return 0;
    }
}
