<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

use Tomaj\Prepositioner\Language\LanguageInterface;

final class Factory
{
    /**
     * Builds a Prepositioner for a built-in language (enum case or its name in any letter case)
     * or for a custom LanguageInterface class `Tomaj\Prepositioner\Language\<Name>Language`.
     *
     * @throws LanguageNotExistsException
     */
    public static function build(Language|string $language, string $escapeString = '#####'): Prepositioner
    {
        if (is_string($language)) {
            $builtIn = Language::fromName($language);
            $definition = $builtIn?->definition() ?? self::customLanguage($language);
        } else {
            $definition = $language->definition();
        }

        return new Prepositioner($definition->prepositions(), $escapeString);
    }

    private static function customLanguage(string $language): LanguageInterface
    {
        $className = '\Tomaj\Prepositioner\Language\\' . ucfirst($language) . 'Language';

        if (!class_exists($className)) {
            throw new LanguageNotExistsException("Language class '{$className}' does not exist");
        }

        $languageInstance = new $className();

        if (!$languageInstance instanceof LanguageInterface) {
            throw new LanguageNotExistsException("Language class '{$className}' must implement LanguageInterface");
        }

        return $languageInstance;
    }
}
