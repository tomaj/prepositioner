<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;
use Tomaj\Prepositioner\Language\CzechLanguage;
use Tomaj\Prepositioner\Language\EmptyLanguage;
use Tomaj\Prepositioner\Language\LanguageInterface;
use Tomaj\Prepositioner\Language\RomanianLanguage;
use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\LanguageNotExistsException;
use Tomaj\Prepositioner\Prepositioner;
use Tomaj\Prepositioner\PrepositionerException;
use Tomaj\Prepositioner\PrepositionerExceptionInterface;

/**
 * Checks the PHP code of the documentation against the current code.
 *
 * Every ```php block of README.md, UPGRADE-*.md and docs/ runs in its own PHP process and must exit
 * with status 0 without writing to stderr:
 *
 * - The process has the Composer autoloader, the classes of the package imported (unless the block
 *   imports or declares them) and `$prepositioner` (Slovak), `$text` and `$userInput` (sample texts).
 * - A block directly after `<!-- snippet: skip -->` is only parsed: code that shows an older version,
 *   needs a framework, or is a fragment. Method signatures are parsed inside an interface.
 * - A ```text block directly after `<!-- snippet: output -->` is the output of the PHP block before it.
 *
 * The runnable examples in examples/ are tested by the examples workflow, not here.
 */
#[CoversNothing]
final class DocsSnippetsTest extends TestCase
{
    private const string SKIP = '<!-- snippet: skip -->';
    private const string OUTPUT = '<!-- snippet: output -->';

    private const array IMPORTS = [
        'Factory' => Factory::class,
        'Language' => Language::class,
        'Prepositioner' => Prepositioner::class,
        'PrepositionerException' => PrepositionerException::class,
        'PrepositionerExceptionInterface' => PrepositionerExceptionInterface::class,
        'LanguageNotExistsException' => LanguageNotExistsException::class,
        'LanguageInterface' => LanguageInterface::class,
        'SlovakLanguage' => SlovakLanguage::class,
        'CzechLanguage' => CzechLanguage::class,
        'RomanianLanguage' => RomanianLanguage::class,
        'EmptyLanguage' => EmptyLanguage::class,
    ];

    /**
     * @return iterable<string, array{string, ?string, bool}>
     */
    public static function markdownBlocks(): iterable
    {
        $root = dirname(__DIR__);
        $upgrades = glob($root . '/UPGRADE-*.md');
        self::assertNotFalse($upgrades);
        $files = array_merge([$root . '/README.md'], $upgrades);
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/docs', \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            \assert($file instanceof \SplFileInfo);
            $path = $file->getPathname();
            if ($file->getExtension() === 'md' && !str_contains($path, '/node_modules/') && !str_contains($path, '/.vitepress/')) {
                $files[] = $path;
            }
        }
        sort($files);

        foreach ($files as $path) {
            $relative = substr($path, strlen($root) + 1);
            foreach (self::blocks((string) file_get_contents($path)) as $line => $block) {
                yield $relative . ':' . $line => $block;
            }
        }
    }

    public function testDocumentationHasRunnableSnippets(): void
    {
        $run = 0;
        $outputs = 0;
        foreach (self::markdownBlocks() as [, $output, $skip]) {
            $run += $skip ? 0 : 1;
            $outputs += $output === null ? 0 : 1;
        }

        self::assertGreaterThan(50, $run);
        self::assertGreaterThan(3, $outputs);
    }

    #[DataProvider('markdownBlocks')]
    public function testMarkdownSnippet(string $code, ?string $expectedOutput, bool $skip): void
    {
        if ($skip) {
            // skipped blocks must still be valid PHP, possibly as a fragment: method signatures,
            // methods of a class, a class header without its body, or an expression
            $candidates = [
                $code,
                "interface Signatures\n{\n" . $this->signatures($code) . "}\n",
                "final class Methods\n{\n" . $code . "}\n",
                (string) preg_replace('/^((final |abstract |readonly )*(class|interface|enum) .+)$/m', '$1 {}', $code),
                '$value = ' . rtrim($code) . ";\n",
            ];
            foreach ($candidates as $candidate) {
                try {
                    self::assertNotSame([], token_get_all("<?php\n" . $candidate, TOKEN_PARSE));
                    return;
                } catch (\ParseError) {
                }
            }
            self::fail("The skipped snippet is not valid PHP, not even as a fragment:\n" . $code);
        }
        self::assertNotSame([], token_get_all("<?php\n" . $code, TOKEN_PARSE));

        $script = tempnam(sys_get_temp_dir(), 'snippet');
        $prepend = tempnam(sys_get_temp_dir(), 'prepend');
        self::assertIsString($script);
        self::assertIsString($prepend);

        try {
            file_put_contents($script, "<?php\n\ndeclare(strict_types=1);\n\n" . $this->imports($code) . $code);
            file_put_contents($prepend, '<?php require ' . var_export(__DIR__ . '/../vendor/autoload.php', true) . ';'
                . ' $prepositioner = Tomaj\Prepositioner\Factory::build("slovak");'
                . ' $text = "Ideme v sobotu a v nedeľu k babke.";'
                . ' $userInput = "<p>Text v článku a k tomu obrázok.</p>";');

            $process = proc_open(
                [PHP_BINARY, '-d', 'auto_prepend_file=' . $prepend, '-d', 'display_errors=stderr', '-d', 'error_reporting=-1', $script],
                [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
            );
            self::assertIsResource($process);
            $stdout = (string) stream_get_contents($pipes[1]);
            $stderr = (string) stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);
        } finally {
            unlink($script);
            unlink($prepend);
        }

        self::assertSame('', $stderr, "The snippet wrote to stderr:\n" . $code);
        self::assertSame(0, $status, "The snippet failed:\n" . $code . "\n" . $stdout);
        if ($expectedOutput !== null) {
            self::assertSame(rtrim($expectedOutput), rtrim($stdout), "The documented output differs:\n" . $code);
        }
    }

    /**
     * Turns documented signatures (`public function x(): string` without a body) into interface methods.
     */
    private function signatures(string $code): string
    {
        return (string) preg_replace('/\)(\s*:\s*[^;{\n]+)?\s*$/m', ')$1;', $code);
    }

    /**
     * `use` statements for the classes of the package the block does not import or declare itself.
     */
    private function imports(string $code): string
    {
        if (preg_match('/^namespace /m', $code) === 1) {
            return '';
        }
        $imports = '';
        foreach (self::IMPORTS as $short => $class) {
            if (preg_match('/^use [^;]*\b' . $short . ';/m', $code) !== 1 && preg_match('/^(final |abstract |readonly )*(class|interface|enum) ' . $short . '\b/m', $code) !== 1) {
                $imports .= 'use ' . $class . ";\n";
            }
        }

        return $imports;
    }

    /**
     * @return array<int, array{string, ?string, bool}> line number => [php code, expected output, skip]
     */
    private static function blocks(string $markdown): array
    {
        $lines = explode("\n", $markdown);
        $code = [];
        $skip = [];
        $outputs = [];
        $lastPhp = null;
        $previous = '';
        $count = count($lines);
        for ($i = 0; $i < $count; $i++) {
            if (preg_match('/^```(\w+)/', $lines[$i], $match) !== 1) {
                if (trim($lines[$i]) !== '') {
                    $previous = trim($lines[$i]);
                }
                continue;
            }
            $start = $i + 1;
            $body = [];
            for ($i++; $i < $count && !str_starts_with($lines[$i], '```'); $i++) {
                $body[] = $lines[$i];
            }
            $text = implode("\n", $body) . "\n";
            if ($match[1] === 'php') {
                $code[$start] = (string) preg_replace('/^<\?php\s*(declare\(strict_types=1\);\s*)?/', '', $text);
                $skip[$start] = $previous === self::SKIP;
                $lastPhp = $start;
            } elseif ($match[1] === 'text' && $previous === self::OUTPUT) {
                self::assertNotNull($lastPhp, 'An output block must follow a PHP block (line ' . $start . ').');
                $outputs[$lastPhp] = $text;
            }
            $previous = '```';
        }

        $blocks = [];
        foreach ($code as $line => $php) {
            $blocks[$line] = [$php, $outputs[$line] ?? null, $skip[$line]];
        }

        return $blocks;
    }
}
