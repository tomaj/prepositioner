<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Tomaj\Prepositioner\Language\LanguageInterface;
use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\Prepositioner;

// A language that is not built in: implement LanguageInterface
final class PolishLanguage implements LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return ['a', 'i', 'o', 'u', 'w', 'z', 'do', 'na', 'od', 'po', 'we', 'ze'];
    }
}

// A built-in list with a few more words
final class SlovakWithNumbersLanguage implements LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return [...new SlovakLanguage()->prepositions(), 'č.', 'str.'];
    }
}

$polish = new Prepositioner(new PolishLanguage()->prepositions());
echo $polish->formatText('Jadę w sobotę do Krakowa i na Śląsk.'), "\n";

$slovak = new Prepositioner(new SlovakWithNumbersLanguage()->prepositions());
echo $slovak->formatText('Pozri str. 12 a č. 5 v prílohe.'), "\n";
