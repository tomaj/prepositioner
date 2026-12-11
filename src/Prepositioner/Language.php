<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

use Tomaj\Prepositioner\Language\CzechLanguage;
use Tomaj\Prepositioner\Language\EmptyLanguage;
use Tomaj\Prepositioner\Language\LanguageInterface;
use Tomaj\Prepositioner\Language\RomanianLanguage;
use Tomaj\Prepositioner\Language\SlovakLanguage;

/**
 * The languages that ship with the package.
 */
enum Language: string
{
    case Slovak = 'slovak';
    case Czech = 'czech';
    case Romanian = 'romanian';
    case Empty = 'empty';

    /**
     * Case-insensitive lookup by name ('slovak', 'Slovak', 'SLOVAK'); null for an unknown name.
     */
    public static function fromName(string $name): ?self
    {
        return self::tryFrom(strtolower($name));
    }

    public function definition(): LanguageInterface
    {
        return match ($this) {
            self::Slovak => new SlovakLanguage(),
            self::Czech => new CzechLanguage(),
            self::Romanian => new RomanianLanguage(),
            self::Empty => new EmptyLanguage(),
        };
    }
}
