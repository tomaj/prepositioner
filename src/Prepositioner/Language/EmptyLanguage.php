<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Language;

final class EmptyLanguage implements LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return [];
    }
}
