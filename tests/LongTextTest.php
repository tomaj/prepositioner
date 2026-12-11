<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Prepositioner;

/**
 * formatText() runs in linear time: about 1 MB of text takes well under a second. Before the fix these
 * inputs took tens of seconds (time grew with the square of the length); the bound is generous so that
 * slow CI runners don't make the test flaky.
 */
#[CoversClass(Prepositioner::class)]
#[CoversClass(Factory::class)]
final class LongTextTest extends TestCase
{
    private const float TIME_LIMIT_SECONDS = 5.0;

    private const int BYTES = 1_000_000;

    /**
     * @return array<string, array{string, string}> the repeated unit and its formatted form
     */
    public static function unitProvider(): array
    {
        return [
            'sentences without tags' => ['Ide k nám a v lese. ', 'Ide k&nbsp;nám a&nbsp;v&nbsp;lese. '],
            'prepositions only' => ['x a v k ', 'x a&nbsp;v&nbsp;k&nbsp;'],
            'quotation marks' => ['"a „v «k ', '"a&nbsp;„v&nbsp;«k&nbsp;'],
            'unclosed tags' => ['<x a ', '<x a&nbsp;'],
        ];
    }

    #[DataProvider('unitProvider')]
    public function testLongTextIsFormattedQuickly(string $unit, string $formattedUnit): void
    {
        $prepositioner = Factory::build('slovak');
        $repeat = intdiv(self::BYTES, strlen($unit));
        $text = str_repeat($unit, $repeat);

        $start = hrtime(true);
        $result = $prepositioner->formatText($text);
        $seconds = (hrtime(true) - $start) / 1e9;

        self::assertSame(str_repeat($formattedUnit, $repeat), $result);
        self::assertLessThan(self::TIME_LIMIT_SECONDS, $seconds, sprintf('%d bytes took %.2f s', strlen($text), $seconds));
    }

    public function testLongWhitespaceInsideTagIsLeftUnchanged(): void
    {
        // Used to exhaust the PCRE backtrack limit and throw
        $text = '<p a' . str_repeat(' ', 100_000) . '>v lese</p>';

        self::assertSame('<p a' . str_repeat(' ', 100_000) . '>v&nbsp;lese</p>', Factory::build('slovak')->formatText($text));
    }
}
