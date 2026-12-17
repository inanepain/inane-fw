<?php

declare(strict_types = 1);

namespace Knot\Tests\TextAdventure;

use Knot\TextAdventure\Config\GameLoader;
use Knot\TextAdventure\Ending;
use Knot\TextAdventure\Engine;
use Knot\TextAdventure\Exception\ConfigException;
use Knot\TextAdventure\Exception\SaveException;
use Knot\TextAdventure\Model\Amount;
use Knot\TextAdventure\Model\Property;
use Knot\TextAdventure\SaveFile;
use Knot\TextAdventure\Script;
use Knot\TextAdventure\State;
use Knot\TextAdventure\StatKind;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/ScriptedIo.php';

final class GameTest extends TestCase {
    private const string SAMPLE  = __DIR__ . '/../../data/adventure/sample.json';
    private const string NORMAL  = __DIR__ . '/../../data/adventure/example-normal.json';
    private const string COMPLEX = __DIR__ . '/../../data/adventure/example-complex.json';
    private const string FERRY   = __DIR__ . '/../../data/adventure/example-ferry.json';
    private const string STATS   = __DIR__ . '/../../data/adventure/example-stats.json';
    private const string FULL    = __DIR__ . '/../../data/adventure/example-full.json';
    private const string WALK    = __DIR__ . '/../../data/adventure/example-walk.json';

    /**
     * @param array<string, mixed> $patch Replacements applied to the sample config.
     *
     * @throws \JsonException If the sample can not be decoded or the copy encoded.
     */
    private function variant(array $patch, string $base = self::SAMPLE): string {
        $data = array_replace_recursive(json_decode(file_get_contents($base), true, flags: JSON_THROW_ON_ERROR), $patch);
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

    public function testSceneTimeoutRedirects(): void {
        $game = new GameLoader()->load(self::NORMAL);
        $io   = new ScriptedIo([0, 2, 0], ['Ann'], [0, 0, 40]);

        try {
            new Engine($game, $io, $io, fn (): float => $io->now)->run();
        } catch (\OutOfBoundsException) {
            // The script ends once the player is back in the hall.
        }

        $this->assertStringContainsString('You have 30 seconds to decide.', $io->text);
        $this->assertStringContainsString("Time's up!", $io->text);
        $this->assertStringContainsString('Stone fingers close', $io->text);
        $this->assertSame(2, substr_count($io->text, 'A cold hall'));
    }

    public function testSceneTimeoutWithoutRedirectRestartsScene(): void {
        $file = $this->variant(['scenes' => ['cellar' => ['limits' => ['time' => ['seconds' => 10]]]]]);
        $game = new GameLoader()->load($file);
        $io   = new ScriptedIo([0, 0], [], [20, 0]);

        $this->assertSame(Ending::Complete, new Engine($game, $io, $io, fn (): float => $io->now)->run());
        $this->assertSame(2, substr_count($io->text, 'damp cellar'));
    }

    public function testGameTimeLimitFailsPlayer(): void {
        $file = $this->variant(['game' => ['timeLimit' => 5]]);
        $game = new GameLoader()->load($file);
        $io   = new ScriptedIo([0, 0], [], [10, 0]);

        $this->assertSame(Ending::Complete, new Engine($game, $io, $io, fn (): float => $io->now)->run());
        $this->assertStringContainsString('Time has run out.', $io->text);
        $this->assertSame(2, substr_count($io->text, 'damp cellar'));
    }

    public function testNonPositiveTimeLimitFails(): void {
        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('timeLimit');

        new GameLoader()->load($this->variant(['game' => ['timeLimit' => 0]]));
    }

    public function testSaveQuitAndResumeKeepsProgress(): void {
        $game = new GameLoader()->load(self::NORMAL);
        $save = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        // Trait, library, take key, then Game menu: save, quit.
        $first = new ScriptedIo([0, 0, 2, 3, 0, 1], ['Ann']);
        $this->assertNull(new Engine($game, $first, $first, save: $save)->run());
        $this->assertTrue($save->exists());
        $this->assertStringContainsString('Game saved.', $first->text);

        // Resuming asks nothing about the character and still carries the key.
        $second = new ScriptedIo([]);

        try {
            new Engine($game, $second, $second, save: $save)->run(true);
        } catch (\OutOfBoundsException) {
            // The script ends at the first menu.
        }

        $this->assertStringContainsString('Resuming Midnight at Harrow Manor.', $second->text);
        $this->assertStringContainsString('You carry: brass key.', $second->text);
        $this->assertStringNotContainsString('Ann turns', $second->text);

        unlink($save->path);
        rmdir(dirname($save->path));
    }

    public function testSaveFromAnotherGameIsRejected(): void {
        $normal = new GameLoader()->load(self::NORMAL);
        $other  = new GameLoader()->load(self::SAMPLE);
        $save   = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        $save->write($normal, new State('hall'));

        try {
            $this->expectException(SaveException::class);
            $this->expectExceptionMessageIsOrContains('different game');
            $save->read($other);
        } finally {
            unlink($save->path);
            rmdir(dirname($save->path));
        }
    }

    public function testInputIsGivenTheTimeLeft(): void {
        $file = $this->variant(['scenes' => ['cellar' => ['limits' => ['time' => ['seconds' => 30]]]], 'game' => ['timeLimit' => 100]]);
        $game = new GameLoader()->load($file);
        $io   = new ScriptedIo([0], [], [12]);

        new Engine($game, $io, $io, fn (): float => $io->now)->run();

        // The scene clock (30s) is tighter than the game clock (100s).
        $this->assertSame([30.0], $io->timeouts);
    }

    public function testSceneNameIsShownAsHeading(): void {
        $game = new GameLoader()->load(self::SAMPLE);
        $io   = new ScriptedIo([0]);

        new Engine($game, $io, $io)->run();

        $this->assertStringContainsString("\nCellar\n", $io->text);
    }

    public function testCharacterTalksWithNpcsAndPaysTheFerryman(): void {
        $game = new GameLoader()->load(self::FERRY);

        // Female, brave, inn, take coin and feather, offer the feather (refused) and the coin
        // (declined) to Elsa, back to the harbour, try the ferry unpaid, pay Tom, board.
        $io = new ScriptedIo([1, 0, 0, 1, 1, 2, 1, 0, 2, 3, 2], ['Ann']);

        $this->assertSame(Ending::Complete, new Engine($game, $io, $io)->run());
        $this->assertStringContainsString('A brave female, travelling alone?', $io->text);
        $this->assertStringContainsString('Ann gives Tom the ferryman a polite nod.', $io->text);
        $this->assertStringContainsString('You give the grey feather to Elsa the innkeeper.', $io->text);
        $this->assertStringContainsString("I'm not a bird, Ann.", $io->text);
        $this->assertStringContainsString('Elsa the innkeeper pushes silver coin back', $io->text);
        $this->assertStringContainsString('You need: silver coin given to Tom the ferryman.', $io->text);
        $this->assertStringContainsString('Tom the ferryman pockets silver coin', $io->text);
        $this->assertStringContainsString('Ann crossed the river', $io->text);
    }

    public function testGivenItemLeavesInventoryAndIsSaved(): void {
        $game = new GameLoader()->load(self::FERRY);
        $save = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        // Female, brave, inn, take coin, back, give the coin to Tom, then Game menu: save, quit.
        $first = new ScriptedIo([1, 0, 0, 1, 0, 3, 4, 0, 1], ['Ann']);
        $this->assertNull(new Engine($game, $first, $first, save: $save)->run());

        $state = $save->read($game);
        $this->assertSame(['silver-coin' => 'ferryman'], $state->given);
        $this->assertNotContains('silver-coin', $state->inventory);

        // After resuming, the ferry is no longer locked and the coin is not carried.
        $second = new ScriptedIo([]);

        try {
            new Engine($game, $second, $second, save: $save)->run(true);
            $this->fail('The script should have run out of picks.');
        } catch (\OutOfBoundsException $e) {
            $this->assertStringContainsString('Board the ferry', $e->getMessage());
            $this->assertStringNotContainsString('needs', $e->getMessage());
        }

        $this->assertStringNotContainsString('You carry', $second->text);

        unlink($save->path);
        rmdir(dirname($save->path));
    }

    public function testRefusedGiftStaysInInventory(): void {
        $game = new GameLoader()->load(self::FERRY);
        $save = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        // Female, brave, inn, take coin, give it to Elsa (declined), then Game menu: save, quit.
        $io = new ScriptedIo([1, 0, 0, 1, 2, 3, 0, 1], ['Ann']);
        $this->assertNull(new Engine($game, $io, $io, save: $save)->run());

        $state = $save->read($game);
        $this->assertSame([], $state->given);
        $this->assertSame(['silver-coin'], $state->inventory);

        unlink($save->path);
        rmdir(dirname($save->path));
    }

    public function testGivenToMustBeKnownAndNonPortable(): void {
        $loader = new GameLoader();
        $patch  = static fn (string $to): array => ['scenes' => ['harbour' => ['outputs' => [2 => ['requires' => [0 => ['givenTo' => $to]]]]]]];

        try {
            $loader->load($this->variant($patch('nobody'), self::FERRY));
            $this->fail('Unknown recipient should be rejected.');
        } catch (ConfigException $e) {
            $this->assertStringContainsString("given to unknown item 'nobody'", $e->getMessage());
        }

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('can not receive items');

        $loader->load($this->variant($patch('feather'), self::FERRY));
    }

    public function testGenderMustBeMaleOrFemale(): void {
        $game = $game = new GameLoader()->load(self::FERRY);

        $this->assertSame(['male', 'female'], $game->types['traveller']->properties['gender']->accepted);
        $this->assertNotNull($game->types['traveller']->properties['gender']->check('other'));
    }

    /**
     * Play until the script runs out of picks and return what was printed.
     *
     * @param list<int>    $picks   Menu choices.
     * @param list<float>  $delays  Seconds taken over each choice.
     * @param array<mixed> $patch   Changes to the stats example.
     */
    private function playStats(array $picks, array $delays = [], array $patch = []): ScriptedIo {
        $game = new GameLoader()->load($patch === [] ? self::STATS : $this->variant($patch, self::STATS));
        $io   = new ScriptedIo($picks, ['Ann'], $delays);

        try {
            new Engine($game, $io, $io, fn (): float => $io->now)->run();
        } catch (\OutOfBoundsException) {
            // The script ends where the picks do.
        }

        return $io;
    }

    public function testAmountsAndKindsParse(): void {
        $this->assertEquals(new Amount(2, 2), Amount::parse(2));
        $this->assertEquals(new Amount(1, 3), Amount::parse('1/3'));
        $this->assertTrue(Amount::parse('this')?->fromActor);
        $this->assertNull(Amount::parse('3/1'));
        $this->assertNull(Amount::parse('lots'));
        $this->assertNull(Amount::parse(-1));
        $this->assertSame(StatKind::Fixed, StatKind::fromConfig('ability'));
        $this->assertSame(StatKind::Regenerative, StatKind::fromConfig('regen'));
        $this->assertNull(StatKind::fromConfig('mystery'));

        for ($i = 0; $i < 50; $i++) {
            $this->assertContains(Amount::parse('1/3')->resolve(), [1, 2, 3]);
        }
    }

    public function testActionOnTargetWithoutTheStatBreaksIt(): void {
        // Take the knife, stab the cup, which has no life.
        $io = $this->playStats([2, 4]);

        $this->assertStringContainsString('Ann stabs clay cup with kitchen knife.', $io->text);
        $this->assertStringContainsString('Clay cup breaks.', $io->text);

        // Gone from play: not listed in a scene description afterwards.
        $this->assertStringNotContainsString('Clay cup loses', $io->text);
    }

    public function testStabbingARatWearsItDownUntilItBreaks(): void {
        // Take the knife and stab the rat (life 3, stabs of 1 to 3) until it breaks.
        $io = $this->playStats([2, 5, 5, 5, 5]);

        $this->assertMatchesRegularExpression('/Fat rat loses [123] Life \(\d left\)\./', $io->text);
        $this->assertStringContainsString('Fat rat breaks.', $io->text);
    }

    public function testFixedStatGatesAndResists(): void {
        // Generic poison (2) against resistance 4 is resisted; dragon juice (7) is not.
        $tonic = $this->playStats([3, 4]);
        $this->assertStringContainsString('has built up a resistance', $tonic->text);
        $this->assertStringNotContainsString('You lose', $tonic->text);

        $juice = $this->playStats([4, 4]);
        $this->assertStringContainsString('downs dragon juice', $juice->text);
        // Dragon juice hits for a random 3 to 7 against life 10.
        $this->assertSame(1, preg_match('/You lose ([3-7]) Life \((\d) left\)\./', $juice->text, $m));
        $this->assertSame(10, (int)$m[1] + (int)$m[2]);
    }

    public function testLosingCharacterLifeReturnsToPreviousSceneFullyRecovered(): void {
        $patch = ['types' => ['trap' => ['actions' => ['snap' => ['stats' => ['life' => '5']]]]]];

        // Passage (5 left), back, passage again (0 left: lost), then look at the character.
        $io = $this->playStats([0, 0, 0, 5, 1], [], $patch);

        $this->assertStringContainsString('Your Life has run out.', $io->text);
        $this->assertStringContainsString('You can not continue.', $io->text);
        $this->assertGreaterThanOrEqual(3, substr_count($io->text, "\nLaboratory\n"));
        $this->assertStringContainsString('Life: 10/10 (+1 every 5 min)', $io->text);
        $this->assertStringContainsString('Poison resistance: 4', $io->text);
    }

    public function testRegenerativeStatRecoversWithPlayTime(): void {
        $patch = ['types' => ['trap' => ['actions' => ['snap' => ['stats' => ['life' => '5']]]]]];

        // Hit to 5, then ten minutes pass before the profile is opened: two points back.
        $io = $this->playStats([0, 1, 1], [0.0, 600.0, 0.0], $patch);

        $this->assertStringContainsString('Life: 7/10 (+1 every 5 min)', $io->text);
    }

    public function testProfileShowsInventoryAndCharacter(): void {
        // Take the knife, then open Profile: inventory, then back out and open character.
        $io = $this->playStats([2, 6, 0, 1]);

        $this->assertStringContainsString("Inventory\n- kitchen knife (Sharp.)", $io->text);
        $this->assertStringContainsString("Character\nName: Ann\nLife: 10/10", $io->text);
    }

    public function testWornStatsAndBrokenItemsAreSaved(): void {
        $patch = ['types' => ['trap' => ['actions' => ['snap' => ['stats' => ['life' => '5']]]]]];
        $game  = new GameLoader()->load($this->variant($patch, self::STATS));
        $save  = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        // Take the knife, break the cup, go through the passage (5 left), then Game menu: save, quit.
        $first = new ScriptedIo([2, 4, 0, 2, 0, 1], ['Ann']);
        $this->assertNull(new Engine($game, $first, $first, save: $save)->run());

        $state = $save->read($game);
        $this->assertSame(['cup'], $state->destroyed);
        $this->assertSame(5, $state->stats['@character']['life']['value']);
        $this->assertSame('lab', $state->previous);

        // Resuming does not set off the trap again, and shows the worn life.
        $second = new ScriptedIo([1, 1], []);

        try {
            new Engine($game, $second, $second, save: $save)->run(true);
        } catch (\OutOfBoundsException) {
            // The script ends after the profile.
        }

        $this->assertStringNotContainsString('hidden dart', $second->text);
        $this->assertStringContainsString('Life: 5/10', $second->text);

        unlink($save->path);
        rmdir(dirname($save->path));
    }

    public function testUnknownStatAndBadAmountAreRejected(): void {
        $loader = new GameLoader();

        try {
            $loader->load($this->variant(['items' => ['rat' => ['stats' => ['luck' => 3]]]], self::STATS));
            $this->fail('Unknown stat should be rejected.');
        } catch (ConfigException $e) {
            $this->assertStringContainsString("uses unknown stat 'luck'", $e->getMessage());
        }

        $this->expectException(ConfigException::class);
        $this->expectExceptionMessageIsOrContains('invalid amount');

        $loader->load($this->variant(['types' => ['knife' => ['actions' => ['stab' => ['stats' => ['life' => 'lots']]]]]], self::STATS));
    }

    /**
     * Picks that take the coin and sword, pay Mara, collect the key and lamp, then reach the hall.
     *
     * Female, brave; stable, take coin, take sword, smash crate, offer coin to Joss (declined), gate,
     * take lamp, light it, pay Mara, courtyard, garden, take key, courtyard, hall.
     *
     * @var list<int>
     */
    private const array TO_HALL = [1, 0, 0, 1, 1, 2, 2, 0, 3, 3, 3, 1, 1, 1, 0, 0];

    /**
     * @param list<int>   $picks  Menu choices.
     * @param list<float> $delays Seconds taken over each choice.
     */
    private function playFull(array $picks, array $delays = []): ScriptedIo {
        $game = new GameLoader()->load(self::FULL);
        $io   = new ScriptedIo($picks, ['Ann', '30'], $delays);

        try {
            $this->assertSame(Ending::Complete, new Engine($game, $io, $io, fn (): float => $io->now)->run());
        } catch (\OutOfBoundsException) {
            // The script ended before the game did.
        }

        return $io;
    }

    public function testFullGameLoadsWithoutWarnings(): void {
        $loader = new GameLoader();
        $game   = $loader->load(self::FULL);

        $this->assertSame([], $loader->warnings);
        $this->assertSame(['life', 'ward'], array_keys($game->stats));
        $this->assertSame(StatKind::Fixed, $game->stats['ward']->kind);
    }

    public function testFullGamePlainEscape(): void {
        // In the hall: strike the hound twice (3 damage each against life 6), then the tower and the boat.
        $io = $this->playFull([...self::TO_HALL, 3, 3, 0, 0]);

        $this->assertStringContainsString('A brave female of 30 out in this fog?', $io->text);
        $this->assertStringContainsString("Joss the stablehand yawns and slides bronze coin back", $io->text);
        $this->assertStringContainsString('Mara the gatekeeper bites bronze coin', $io->text);
        $this->assertStringContainsString('The lamp pushes back the dark.', $io->text);
        $this->assertStringContainsString('Ann flinches as Cinder the hound snarls.', $io->text);
        $this->assertStringContainsString('Cinder the hound yelps as short sword cuts it.', $io->text);
        $this->assertStringContainsString('Cinder the hound breaks.', $io->text);
        $this->assertStringContainsString('You have 30 seconds to decide.', $io->text);
        $this->assertStringContainsString('Ann the brave left the keep', $io->text);
    }

    public function testFullGameVaultThroughRestartingTimer(): void {
        // Strike twice, use the key (a scene action), let the rune timer run out once, then press the runes.
        $picks  = [...self::TO_HALL, 3, 3, 3, 0, 0];
        $delays = [...array_fill(0, count(self::TO_HALL) + 3, 0.0), 30.0, 0.0];

        $io = $this->playFull($picks, $delays);

        $this->assertStringContainsString('Ann turns brass key and the Rune door swings open.', $io->text);
        $this->assertStringContainsString("Time's up!", $io->text);
        $this->assertSame(2, substr_count($io->text, 'Three glowing runes'));
        $this->assertStringContainsString('walks out a rich female', $io->text);
    }

    public function testFullGameWardResistsRootButNotVenom(): void {
        // Garden: take the bitter root and drink it, then take the viper venom and drink that.
        $io = $this->playFull([...array_slice(self::TO_HALL, 0, 14), 3, 3, 2, 2]);

        $this->assertStringContainsString("swallows bitter root.\nIt tastes foul, but Ann's ward holds.\n", $io->text);

        $after = substr($io->text, (int)strpos($io->text, 'the world tilts'));
        $this->assertStringContainsString('downs viper venom', $io->text);
        $this->assertMatchesRegularExpression('/You lose [234] Life \(\d+ left\)\./', $after);
    }

    /**
     * Play the walking example until the script runs out of picks or the game ends.
     *
     * @param list<int>    $picks  Menu choices.
     * @param list<float>  $delays Seconds taken over each choice.
     * @param array<mixed> $patch  Changes to the walking example.
     */
    private function playWalk(array $picks, array $delays = [], array $patch = []): ScriptedIo {
        $game = new GameLoader()->load($patch === [] ? self::WALK : $this->variant($patch, self::WALK));
        $io   = new ScriptedIo($picks, ['Ann'], $delays);

        try {
            new Engine($game, $io, $io, fn (): float => $io->now)->run();
        } catch (\OutOfBoundsException) {
            // The script ends where the picks do.
        }

        return $io;
    }

    public function testWalkTakesEveryStepBeforeArriving(): void {
        // North through the long tunnel: six steps, then the mine.
        $io = $this->playWalk([0, 0, 0, 0, 0, 0, 0]);

        $this->assertStringContainsString('It is 6 steps to the end.', $io->text);
        $this->assertStringContainsString('Water drips from the roof.', $io->text);
        $this->assertStringContainsString('The walls close in and the air turns cold.', $io->text);
        $this->assertStringContainsString('You keep going, step 6 of 6.', $io->text);
        $this->assertSame(1, substr_count($io->text, "\nOld mine\n"));
        $this->assertStringContainsString('Ann made it home', $io->text);

        // The destination is not described until the last step.
        $this->assertLessThan(strpos($io->text, "\nOld mine\n"), strpos($io->text, 'You keep going, step 6 of 6.'));
    }

    public function testSameWallpaperSceneIsReusedWithAnotherLength(): void {
        // East through the same tunnel scene: two steps, then the cabin.
        $io = $this->playWalk([2, 0, 0]);

        $this->assertStringContainsString('It is 2 steps to the end.', $io->text);
        $this->assertStringNotContainsString('step 3 of', $io->text);
        $this->assertStringContainsString("\nCabin\n", $io->text);
    }

    public function testTurningBackReturnsToTheStartOfTheWalk(): void {
        // Two steps up the tunnel, turn back, then the forest path (three steps) and the cabin track.
        $io = $this->playWalk([0, 0, 0, 1, 1, 0, 0, 0, 0]);

        $this->assertStringContainsString('You turn back.', $io->text);
        $this->assertSame(2, substr_count($io->text, "\nCrossroads\n"));
        $this->assertSame(0, substr_count($io->text, "\nOld mine\n"));
        $this->assertStringContainsString('Branches creak overhead. (3 of 3)', $io->text);
        $this->assertStringContainsString("\nCabin\n", $io->text);
    }

    public function testWalkIsSavedAndResumedMidWay(): void {
        $game = new GameLoader()->load(self::WALK);
        $save = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        // North, two steps, then Game menu: save, quit.
        $first = new ScriptedIo([0, 0, 0, 4, 0, 1], ['Ann']);
        $this->assertNull(new Engine($game, $first, $first, save: $save)->run());

        $walk = $save->read($game)->walk;
        $this->assertSame(['origin' => 'crossroads', 'before' => null, 'destination' => 'mine', 'via' => 'tunnel', 'step' => 2, 'steps' => 6, 'label' => 'Go north through the long tunnel'], $walk);

        // Resuming picks up on step 3 without the rockfall happening again; four more steps arrive.
        $second = new ScriptedIo([0, 0, 0, 0], []);
        $this->assertSame(Ending::Complete, new Engine($game, $second, $second, save: $save)->run(true));

        $this->assertStringContainsString('You are on step 2 of 6.', $second->text);
        $this->assertStringNotContainsString('Grit and loose stones', $second->text);
        $this->assertStringContainsString("\nOld mine\n", $second->text);

        unlink($save->path);
        rmdir(dirname($save->path));
    }

    public function testTimeoutRedirectEndsTheWalk(): void {
        $patch = ['scenes' => ['tunnel' => ['limits' => ['time' => ['seconds' => 10, 'redirect' => 'mine']]]]];

        // North, then far too long over the first step.
        $io = $this->playWalk([0, 0], [0.0, 20.0], $patch);

        $this->assertStringContainsString("Time's up!", $io->text);
        $this->assertStringContainsString("\nOld mine\n", $io->text);
        $this->assertStringNotContainsString('step 1 of 6.', $io->text);
    }

    public function testDestinationRequirementsAreCheckedBeforeWalking(): void {
        $patch = ['scenes' => ['mine' => ['limits' => ['requires' => [['item' => 'rusty-pick', 'failure' => 'You would not get through the mine without a pick.']]]]]];

        // North is refused up front; east (two steps) still works.
        $io = $this->playWalk([0, 2, 0, 0], [], $patch);

        $this->assertStringContainsString('You would not get through the mine without a pick.', $io->text);
        $this->assertStringNotContainsString('It is 6 steps to the end.', $io->text);
        $this->assertStringContainsString("\nCabin\n", $io->text);
    }

    public function testLosingLifeInTheTunnelReturnsToTheStartOfTheWalk(): void {
        $patch = ['types' => ['trap' => ['actions' => ['rockfall' => ['stats' => ['life' => '8']]]]]];

        // The rockfall on entering the tunnel kills; the player is back at the crossroads with full life.
        $io = $this->playWalk([0, 3, 1], [], $patch);

        $this->assertStringContainsString('Your Life has run out.', $io->text);
        $this->assertSame(2, substr_count($io->text, "\nCrossroads\n"));
        $this->assertStringContainsString('Life: 8/8', $io->text);
        $this->assertStringNotContainsString('It is 6 steps to the end.' . "\nYou see", $io->text);
    }

    public function testSavedWalkMustBeInsideItsWallpaperScene(): void {
        $game = new GameLoader()->load(self::WALK);
        $save = new SaveFile(sys_get_temp_dir() . '/adv-' . bin2hex(random_bytes(4)) . '/save.json');

        $first = new ScriptedIo([0, 0, 0, 4, 0, 1], ['Ann']);
        new Engine($game, $first, $first, save: $save)->run();

        $data = json_decode((string)file_get_contents($save->path), true);
        $bad = $data;
        $bad['state']['walk']['step'] = 6;

        file_put_contents($save->path, json_encode($bad));

        $this->expectException(\Knot\TextAdventure\Exception\SaveException::class);

        try {
            $save->read($game);
        } finally {
            unlink($save->path);
            rmdir(dirname($save->path));
        }
    }

    public function testSharedWallpaperDoesNotLendDestinationsAndCanTurnBack(): void {
        $scene = static fn (string $id, array $links = [], ?Ending $ending = null): \Knot\TextAdventure\Model\Scene => new \Knot\TextAdventure\Model\Scene($id, $id, '', '', $links, $ending);
        $walk  = static fn (string $to): \Knot\TextAdventure\Model\Link => new \Knot\TextAdventure\Model\Link($to, $to, [], new \Knot\TextAdventure\Model\Transition('w', 2));
        $plain = static fn (string $to): \Knot\TextAdventure\Model\Link => new \Knot\TextAdventure\Model\Link($to, $to);

        $graph = new \Knot\TextAdventure\Config\Graph([
            's' => $scene('s', [$walk('x'), $plain('c')]),
            'b' => $scene('b', [$walk('c')]),
            'a' => $scene('a', [$walk('x')]),
            'w' => $scene('w'),
            'x' => $scene('x', [], Ending::Dead),
            'c' => $scene('c', [], Ending::Complete),
        ]);

        $good = $graph->canComplete();
        $this->assertContains('w', $good);
        $this->assertNotContains('a', $good);
    }

    public function testWalkExampleHasNoWarningsAndBadTransitionsAreRejected(): void {
        $loader = new GameLoader();
        $loader->load(self::WALK);
        $this->assertSame([], $loader->warnings);

        $bad = static fn (array $transition): array => ['scenes' => ['crossroads' => ['outputs' => [0 => ['transition' => $transition]]]]];

        foreach ([
            [['scene' => 'nowhere'], "uses unknown scene 'nowhere'"],
            [['scene' => 'mine'], 'which is an ending'],
            [['steps' => 0], 'at least 1 step'],
        ] as [$transition, $message]) {
            try {
                $loader->load($this->variant($bad($transition), self::WALK));
                $this->fail("Transition should be rejected: $message");
            } catch (ConfigException $e) {
                $this->assertStringContainsString($message, $e->getMessage());
            }
        }
    }
}
