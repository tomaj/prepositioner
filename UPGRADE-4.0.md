# Upgrading from prepositioner 3.x to 4.0

This file lists the changes in 4.0 that may need work in your application. The full list of changes is in [CHANGELOG.md](https://github.com/tomaj/prepositioner/blob/master/CHANGELOG.md).

## Requirements

- PHP 8.2 or newer (3.x ran on PHP 7.2+).

## Unicode matching (`/u` modifier)

All patterns use the `/u` modifier. Prepositions with diacritics and upper-case letters outside ASCII are matched correctly now (`Či`, `În`). If you relied on the ASCII-only behaviour, results can change.

<!-- snippet: skip -->
```php
// 3.x: "Či" at the start of a sentence was not matched
// 4.0
echo Factory::build('slovak')->formatText('Či to vieš?');
// Či&nbsp;to vieš?
```

## `formatText()` throws `PrepositionerException`

A failing regular expression (malformed UTF-8, PCRE limits) used to return the original text silently. Now `formatText()` throws `Tomaj\Prepositioner\PrepositionerException`.

<!-- snippet: skip -->
```php
// 3.x
$result = $prepositioner->formatText($text);

// 4.0
try {
    $result = $prepositioner->formatText($text);
} catch (\Tomaj\Prepositioner\PrepositionerException $e) {
    $result = $text;
}
```

## `Factory::build()` validates the language class

The class found for a language name must implement `Tomaj\Prepositioner\Language\LanguageInterface`; otherwise `Factory::build()` throws `LanguageNotExistsException` with a message naming the class.

<!-- snippet: skip -->
```php
// 4.0
namespace Tomaj\Prepositioner\Language;

class GermanLanguage implements LanguageInterface
{
    public function prepositions(): array
    {
        return ['an', 'auf', 'in'];
    }
}
```

## Development tooling

PHPUnit 10/11, PSR-12 coding standard and PHPStan with strict rules. This only matters if you run the package's own test suite.

# Upgrading from prepositioner 2.x to 3.0

- PHP 7.2 or newer (not 7.3 as previously stated).
- Custom language classes moved from the `Tomaj\Prepositioner\Languages` namespace to `Tomaj\Prepositioner\Language`. If you use your own language class (with or without `Tomaj\Prepositioner\Factory`), change its namespace.
- Every file has `declare(strict_types=1);`.
