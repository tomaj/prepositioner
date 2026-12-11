<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Language;

final class CzechLanguage implements LanguageInterface
{
    /**
     * @return array<int, string>
     */
    #[\Override]
    public function prepositions(): array
    {
        return [
            /* 1 letter */
            'a',
            'i',
            'k',
            'o',
            'v',
            'u',
            'z',
            's',

            /* 2 letters */
            'do',
            'na',
            'od',
            'po',
            'ze',
            'ku',
            'ze',

            /* 3+ letters */
            'nad',
            'pod',
            'př',
            'před',
            'při',
        ];
    }
}
