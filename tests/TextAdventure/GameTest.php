<?php

declare(strict_types = 1);

namespace Knot\Tests\TextAdventure;

use Knot\TextAdventure\Config\GameLoader;
use Knot\TextAdventure\Ending;
use Knot\TextAdventure\Engine;
use Knot\TextAdventure\Exception\ConfigException;
use Knot\TextAdventure\Input;
use Knot\TextAdventure\Output;
use Knot\TextAdventure\Script;
use PHPUnit\Framework\TestCase;

final class GameTest extends TestCase {
    private const string SAMPLE = __DIR__ . '/../../data/adventure/sample.json';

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

        // Tunnel (dies, rewinds to the cellar), then stairs.
        $input = new class ([1, 0]) implements Input {
            public function __construct(private array $picks) {}

            public function choose(array $options): int {
                return array_shift($this->picks);
            }
        };
        $output = new class implements Output {
            public string $text = '';

            public function write(string $text): void {
                $this->text .= $text . "\n";
            }
        };

        $this->assertSame(Ending::Complete, new Engine($game, $input, $output)->run());
        $this->assertStringContainsString('floor gives way', $output->text);
        $this->assertStringContainsString('Thanks for playing!', $output->text);
    }
}
