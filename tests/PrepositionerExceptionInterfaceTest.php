<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\LanguageNotExistsException;
use Tomaj\Prepositioner\Prepositioner;
use Tomaj\Prepositioner\PrepositionerException;
use Tomaj\Prepositioner\PrepositionerExceptionInterface;

#[CoversClass(Factory::class)]
#[CoversClass(Prepositioner::class)]
#[CoversClass(LanguageNotExistsException::class)]
#[CoversClass(PrepositionerException::class)]
final class PrepositionerExceptionInterfaceTest extends TestCase
{
    public function testUnknownLanguageIsCaughtByThePackageExceptionType(): void
    {
        try {
            Factory::build('klingon');
            self::fail('An unknown language must throw');
        } catch (PrepositionerExceptionInterface $e) {
            self::assertInstanceOf(LanguageNotExistsException::class, $e);
        }
    }

    public function testRegexFailureIsCaughtByThePackageExceptionType(): void
    {
        try {
            new Prepositioner(['a'])->formatText("\xFF a b");
            self::fail('Malformed UTF-8 must throw');
        } catch (PrepositionerExceptionInterface $e) {
            self::assertInstanceOf(PrepositionerException::class, $e);
        }
    }
}
