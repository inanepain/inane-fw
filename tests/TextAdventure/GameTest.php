<?php

declare(strict_types = 1);

namespace Knot\Tests\TextAdventure;

use Knot\TextAdventure\Config\GameLoader;
use Knot\TextAdventure\Ending;
use Knot\TextAdventure\Engine;
use Knot\TextAdventure\Exception\ConfigException;
use Knot\TextAdventure\Model\Property;
use Knot\TextAdventure\Script;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/ScriptedIo.php';

final class GameTest extends TestCase {
    private const string SAMPLE  = __DIR__ . '/../../data/adventure/sample.json';
    private const string NORMAL  = __DIR__ . '/../../data/adventure/example-normal.json';
    private const string COMPLEX = __DIR__ . '/../../data/adventure/example-complex.json';

    /**
     * @param array<string, mixed> $patch Replacements applied to the sample config.
     *
     * @throws \JsonException If the sample can not be decoded or the copy encoded.
     */
    private function variant(array $patch): string {
        $data = array_replace_recursive(json_decode(file_get_contents(self::SAMPLE), true, flags: JSON_THROW_ON_ERROR), $patch);
        $file = tempnam(sys_get_temp_dir(), 'adv');
        file_put_contents($file, json_encode($data, JSON_THROW_ON_ERROR));

        return $file;
    }

    public function testSampleLoads(): void {
        $game = new GameLoader()->load(self::SAMPLE);

        $this->assertSame('The Cellar', $game->name);
        $this->assertCount(3, $game->scenes);
    }

    public function testMissingStartFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains("Start scene 'nowhere'");

        new GameLoader()->load($this->variant(['game' => ['start' => 'nowhere']]));
    }

    public function testUnreachableEndFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('No completed ending');

        // Stairs no longer completes the game, so no ending can be reached.
        new GameLoader()->load($this->variant(['scenes' => ['stairs' => ['ending' => 'dead']]]));
    }

    public function testUnsupportedStructureVersionFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('TextAdventureGameVersion');

        new GameLoader()->load($this->variant(['game' => ['TextAdventureGameVersion' => '2.0']]));
    }

    public function testBrokenLinkFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains("unknown scene 'ghost'");

        new GameLoader()->load($this->variant(['scenes' => ['cellar' => ['outputs' => [1 => ['scene' => 'ghost']]]]]));
    }

    public function testScriptRendersReferences(): void {
        $out = Script::render('{{self}} holds {{this.effect}} and {{nope}}.', [
            'self' => ['name' => 'Ann'],
            'this' => ['effect' => 'fire'],
        ]);

        $this->assertSame('Ann holds fire and [?nope].', $out);
    }

    public function testPlayThroughDeathThenWin(): void {
        $game = new GameLoader()->load(self::SAMPLE);
        $io   = new ScriptedIo([1, 0]);

        // Tunnel (dies, rewinds to the cellar), then stairs.
        $this->assertSame(Ending::Complete, new Engine($game, $io, $io)->run());
        $this->assertStringContainsString('floor gives way', $io->text);
        $this->assertStringContainsString('Thanks for playing!', $io->text);
    }

    public function testKeyGatesSceneThenUnlockActionMoves(): void {
        $game = new GameLoader()->load(self::NORMAL);

        // Trait, locked cellar door, library, take key, hall, cellar door, unlock action, vault.
        $io = new ScriptedIo([0, 3, 0, 2, 1, 3, 2, 0], ['Ann']);

        $this->assertSame(Ending::Complete, new Engine($game, $io, $io)->run());
        $this->assertStringContainsString('You need the right key.', $io->text);
        $this->assertStringContainsString('turns with a heavy clunk', $io->text);
        $this->assertStringContainsString('Ann turns brass key', $io->text);
    }

    public function testCharacterFieldsAreValidated(): void {
        $game = new GameLoader()->load(self::NORMAL);
        $io   = new ScriptedIo([0], ['x', 'Ann']);

        try {
            new Engine($game, $io, $io)->run();
        } catch (\OutOfBoundsException) {
            // The script ends after character creation and the first menu.
        }

        $this->assertStringContainsString("'name' is not in the expected format.", $io->text);
        $this->assertStringContainsString('Entrance hall', $game->scenes['hall']->name);
    }

    public function testActionsTriggerResponsesAndCreatureActsOnEntry(): void {
        $game = new GameLoader()->load(self::COMPLEX);

        // Trait, boathouse, take lantern/acid/sleep, dock, gallery, hall, den, pour acid.
        $io = new ScriptedIo([0, 0, 1, 3, 3, 0, 1, 0, 0, 6], ['Ann', '30']);

        try {
            new Engine($game, $io, $io)->run();
        } catch (\OutOfBoundsException) {
            // The script ends after the pour.
        }

        $this->assertStringContainsString("lantern's glow", $io->text);
        $this->assertStringContainsString('the Guardian bellows', $io->text);
        $this->assertStringContainsString('Ann flinches as the Guardian roars.', $io->text);
        $this->assertStringContainsString('Ann pours vial of acid over the Guardian and grins as the acid takes effect.', $io->text);
        $this->assertStringContainsString('the Guardian recoils from the vial of acid', $io->text);
    }

    public function testExamplesLoad(): void {
        $loader = new GameLoader();

        $this->assertSame('Midnight at Harrow Manor', $loader->load(self::NORMAL)->name);
        $this->assertSame('The Sunken Observatory', $loader->load(self::COMPLEX)->name);
    }

    public function testUnknownItemTypeFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains("unknown type 'ghost'");

        new GameLoader()->load($this->variant(['items' => ['rock' => ['type' => 'ghost']]]));
    }

    public function testStartSceneCanNotRequireItems(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('start scene can not have item requirements');

        new GameLoader()->load($this->variant(['scenes' => ['cellar' => ['limits' => ['requires' => [['item' => 'rock']]]]]]));
    }

    public function testPropertyCheck(): void {
        $list  = new Property('trait', accepted: ['brave', 'quick']);
        $int   = new Property('age', accepted: 'int', validation: '/^[0-9]{2}$/');

        $this->assertNull($list->check('brave'));
        $this->assertNotNull($list->check('lazy'));
        $this->assertNull($int->check('42'));
        $this->assertNotNull($int->check('4'));
        $this->assertNotNull($int->check('abc'));
    }
}
