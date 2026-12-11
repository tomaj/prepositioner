<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\Prepositioner;
use Tomaj\Prepositioner\PrepositionerException;

#[CoversClass(Prepositioner::class)]
final class ProtectedElementsTest extends TestCase
{
    private Prepositioner $prepositioner;

    #[\Override]
    protected function setUp(): void
    {
        $this->prepositioner = new Prepositioner(new SlovakLanguage()->prepositions());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function protectedElementProvider(): iterable
    {
        foreach (['script', 'style', 'pre', 'code', 'kbd', 'samp', 'textarea'] as $element) {
            yield $element => ["<{$element}>a v k = 1; s o</{$element}>"];
            yield "{$element} with attributes" => ["<{$element} class=\"x\" data-a=\"v k\">a v k = 1</{$element}>"];
            yield "{$element} upper case" => ['<' . strtoupper($element) . ' id="a">a v k = 1</' . strtoupper($element) . '>'];
            yield "{$element} with a line break in the tag" => ["<{$element}\nclass=\"x\">a v\nk = 1</{$element}\n>"];
        }
        yield 'comment' => ['<!-- a v k = 1 -->'];
        yield 'multi-line comment' => ["<!--\na v\nk = 1\n-->"];
    }

    #[DataProvider('protectedElementProvider')]
    public function testContentIsUnchanged(string $html): void
    {
        self::assertSame($html, $this->prepositioner->formatText($html));
    }

    #[DataProvider('protectedElementProvider')]
    public function testTextAroundIsFormatted(string $html): void
    {
        self::assertSame(
            "Ja a&nbsp;ty {$html} v&nbsp;dome {$html} k&nbsp;nám",
            $this->prepositioner->formatText("Ja a ty {$html} v dome {$html} k nám"),
        );
    }

    public function testIssueExample(): void
    {
        $html = '<script>var a = 1; if (x) a = 2;</script><pre>cd do adresára</pre><code>k = v</code>';

        self::assertSame($html, $this->prepositioner->formatText($html));
    }

    public function testNestedCodeInPre(): void
    {
        $html = '<p>Príkaz v termináli:</p><pre><code>cd do adresára\na potom</code></pre><p>a hotovo</p>';

        self::assertSame(
            '<p>Príkaz v&nbsp;termináli:</p><pre><code>cd do adresára\na potom</code></pre><p>a&nbsp;hotovo</p>',
            $this->prepositioner->formatText($html),
        );
    }

    public function testUnclosedScriptIsLeftUntouchedToTheEnd(): void
    {
        self::assertSame(
            'v&nbsp;dome <script>var a = 1; if (x) a = 2; v dome',
            $this->prepositioner->formatText('v dome <script>var a = 1; if (x) a = 2; v dome'),
        );
    }

    public function testUnclosedCommentIsLeftUntouchedToTheEnd(): void
    {
        self::assertSame('v&nbsp;dome <!-- v dome', $this->prepositioner->formatText('v dome <!-- v dome'));
    }

    public function testEachElementEndsAtItsOwnClosingTag(): void
    {
        self::assertSame(
            '<code>a b</code> a&nbsp;b <pre>a b</pre> a&nbsp;b <!-- a b --> a&nbsp;b',
            $this->prepositioner->formatText('<code>a b</code> a b <pre>a b</pre> a b <!-- a b --> a b'),
        );
    }

    public function testElementsWhoseNameOnlyStartsWithAProtectedNameAreFormatted(): void
    {
        self::assertSame(
            '<prefix>a&nbsp;b</prefix> <codex>v&nbsp;dome</codex> <stylesheet>k&nbsp;nám</stylesheet>',
            $this->prepositioner->formatText('<prefix>a b</prefix> <codex>v dome</codex> <stylesheet>k nám</stylesheet>'),
        );
    }

    public function testClosingTagMustMatchTheElement(): void
    {
        // </code> does not close <pre>, so the pre content runs to </pre>
        self::assertSame(
            '<pre>a b</code> v dome</pre> k&nbsp;nám',
            $this->prepositioner->formatText('<pre>a b</code> v dome</pre> k nám'),
        );
    }

    public function testEscapeMarkersInsideProtectedElementsAreKept(): void
    {
        self::assertSame(
            '<code>#####a#####</code> a b',
            $this->prepositioner->formatText('<code>#####a#####</code> #####a##### b'),
        );
    }

    public function testMultiByteTextAroundProtectedElements(): void
    {
        self::assertSame(
            'Šťastný a&nbsp;žltý <code>č a ž</code> o&nbsp;ďatľoch',
            $this->prepositioner->formatText('Šťastný a žltý <code>č a ž</code> o ďatľoch'),
        );
    }

    public function testOpeningTagWithoutItsEndIsLeftUntouchedToTheEnd(): void
    {
        // Matching to the end keeps the split linear on hostile input like "<script <script <script …"
        self::assertSame(
            'v&nbsp;dome <pre class="x" v dome <script v dome',
            $this->prepositioner->formatText('v dome <pre class="x" v dome <script v dome'),
        );
        $hostile = str_repeat('<script ', 200_000);
        self::assertSame($hostile, $this->prepositioner->formatText($hostile));
    }

    public function testLargeElementsDoNotHitThePcreBacktrackLimit(): void
    {
        // An inline script or style with a data URI easily exceeds pcre.backtrack_limit (1 000 000) bytes
        $content = str_repeat('var a = "v dome"; <b> - ', 60_000);
        foreach (["<script>{$content}</script>", "<!--{$content}-->", "<style>{$content}</style>"] as $html) {
            self::assertSame("{$html} v&nbsp;dome", $this->prepositioner->formatText("{$html} v dome"));
        }
    }

    public function testMalformedUtf8InsideProtectedElementsIsReturnedUnchanged(): void
    {
        self::assertSame("<code>\xFF a b</code> a&nbsp;b", $this->prepositioner->formatText("<code>\xFF a b</code> a b"));
    }

    public function testMalformedUtf8OutsideProtectedElementsStillThrows(): void
    {
        try {
            $this->prepositioner->formatText("<code>x</code> \xFF a b");
            self::fail('Malformed UTF-8 must throw');
        } catch (PrepositionerException $e) {
            self::assertSame('preg_replace failed: Malformed UTF-8 data', $e->getMessage());
        }
    }
}
