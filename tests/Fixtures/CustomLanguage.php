<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Language;

/**
 * A custom language outside the built-in set, found by Factory::build('custom').
 */
final class CustomLanguage implements LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return ['zum'];
    }
}
