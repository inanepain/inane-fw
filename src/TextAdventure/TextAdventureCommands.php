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
use Inane\Console\Command\Option;
use Knot\TextAdventure\Config\GameLoader;
use Knot\TextAdventure\Exception\ConfigException;
use Knot\TextAdventure\Exception\SaveException;

class TextAdventureCommands {
    /**
     * Play a text adventure.
     *
     * @param string      $file   Game config file (JSON).
     * @param null|string $save   Save file, defaults to data/adventure/saves/<game>.json.
     * @param bool        $resume Continue from the save file.
     *
     * @return int Exit code, 1 if the player could not finish, otherwise 0.
     *
     * @throws ConfigException If the game config is invalid.
     * @throws SaveException If resuming without a usable save.
     */
    #[Command('adventure:play', 'Play a text adventure', ['ap'])]
    public function play(
        #[Argument('Game config file', required: true)]
        string $file,
        #[Option('save', 's', 'Save file path')]
        ?string $save = null,
        #[Option('resume', 'r', 'Resume from the save file', valueless: true)]
        bool $resume = false,
    ): int {
        $game = new GameLoader()->load($file);
        $io   = new ConsoleIo();
        $save = new SaveFile($save ?? dirname(__DIR__, 2) . '/data/adventure/saves/' . basename($file, '.json') . '.json');

        if (!$resume) {
            $io->write("{$game->name} v{$game->version}");
            $io->write($game->description);
        }

        return new Engine($game, $io, $io, save: $save)->run($resume) === Ending::Dead ? 1 : 0;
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
