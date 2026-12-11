<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;
use Tomaj\Prepositioner\Language\CzechLanguage;
use Tomaj\Prepositioner\Language\EmptyLanguage;
use Tomaj\Prepositioner\Language\RomanianLanguage;
use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\Prepositioner;

#[CoversClass(Language::class)]
#[CoversClass(Factory::class)]
#[CoversClass(Prepositioner::class)]
#[CoversClass(SlovakLanguage::class)]
#[CoversClass(CzechLanguage::class)]
#[CoversClass(RomanianLanguage::class)]
#[CoversClass(EmptyLanguage::class)]
final class LanguageEnumTest extends TestCase
{
    /**
     * @return iterable<string, array{Language, class-string}>
     */
    public static function definitionProvider(): iterable
    {
        yield 'slovak' => [Language::Slovak, SlovakLanguage::class];
        yield 'czech' => [Language::Czech, CzechLanguage::class];
        yield 'romanian' => [Language::Romanian, RomanianLanguage::class];
        yield 'empty' => [Language::Empty, EmptyLanguage::class];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('definitionProvider')]
    public function testDefinition(Language $language, string $class): void
    {
        self::assertSame($class, $language->definition()::class);
    }

    public function testFromNameIgnoresLetterCase(): void
    {
        self::assertSame(Language::Slovak, Language::fromName('slovak'));
        self::assertSame(Language::Slovak, Language::fromName('Slovak'));
        self::assertSame(Language::Slovak, Language::fromName('SLOVAK'));
        self::assertSame(Language::Romanian, Language::fromName('RoMaNiAn'));
    }

    public function testFromNameReturnsNullForUnknownName(): void
    {
        self::assertNull(Language::fromName('english'));
        self::assertNull(Language::fromName(''));
    }

    public function testFactoryBuildsFromEnum(): void
    {
        self::assertSame('v&nbsp;dome', Factory::build(Language::Slovak)->formatText('v dome'));
        self::assertSame('před&nbsp;domem', Factory::build(Language::Czech)->formatText('před domem'));
        self::assertSame('cu&nbsp;tine', Factory::build(Language::Romanian)->formatText('cu tine'));
        self::assertSame('v dome', Factory::build(Language::Empty)->formatText('v dome'));
    }

    public function testFactoryPassesEscapeStringForEnum(): void
    {
        self::assertSame('v dome', Factory::build(Language::Slovak, '@@')->formatText('@@v@@ dome'));
    }

    /**
     * A fresh process, so the language classes are not loaded yet: the 4.x class-name lookup
     * found 'SLOVAKLanguage' only on case-insensitive file systems or after SlovakLanguage was loaded.
     */
    #[RunInSeparateProcess]
    public function testFactoryBuildsBuiltInLanguageByNameInAnyLetterCase(): void
    {
        self::assertFalse(class_exists(SlovakLanguage::class, false));
        self::assertFalse(class_exists(CzechLanguage::class, false));
        self::assertSame('za&nbsp;domom', Factory::build('SLOVAK')->formatText('za domom'));
        self::assertSame('před&nbsp;domem', Factory::build('cZECH')->formatText('před domem'));
    }
}
