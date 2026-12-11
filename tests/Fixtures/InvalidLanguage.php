<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Language;

/**
 * A class in the language namespace that does not implement LanguageInterface (Factory must reject it).
 */
final class InvalidLanguage
{
    /**
     * @return list<string>
     */
    public function prepositions(): array
    {
        return ['zum'];
    }
}
