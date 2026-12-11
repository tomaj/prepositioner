<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;
use Tomaj\Prepositioner\LanguageNotExistsException;
use Tomaj\Prepositioner\PrepositionerException;
use Tomaj\Prepositioner\PrepositionerExceptionInterface;

// An unknown language name, e.g. from a configuration or a locale
try {
    Factory::build('klingon');
} catch (LanguageNotExistsException $e) {
    echo get_class($e), ': ', $e->getMessage(), "\n";
}

// A fallback for unknown locales: the Empty language leaves the text as it is
foreach (['sk', 'cs', 'en'] as $locale) {
    $language = match ($locale) {
        'sk' => Language::Slovak,
        'cs' => Language::Czech,
        default => Language::Empty,
    };
    echo $locale, ': ', Factory::build($language)->formatText('a v dome'), "\n";
}

// Malformed UTF-8 (e.g. Windows-1250 text read as UTF-8) throws instead of returning broken text
$windows1250 = "Ide v \xE8ase";
try {
    Factory::build(Language::Slovak)->formatText($windows1250);
} catch (PrepositionerException $e) {
    echo get_class($e), ': ', $e->getMessage(), "\n";
}

// One catch for everything the package throws; fall back to the original text
function formatOrKeep(string $text, string $language): string
{
    try {
        return Factory::build($language)->formatText($text);
    } catch (PrepositionerExceptionInterface) {
        return $text;
    }
}

echo formatOrKeep('a v dome', 'slovak'), "\n";
echo formatOrKeep('a v dome', 'klingon'), "\n";
echo bin2hex(formatOrKeep($windows1250, 'slovak')), "\n";
