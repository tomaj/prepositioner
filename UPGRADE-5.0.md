# Upgrading from prepositioner 4.x to 5.0

This file lists the changes in 5.0 that may need work in your application. The full list of changes is in [CHANGELOG.md](https://github.com/tomaj/prepositioner/blob/master/CHANGELOG.md).

Checklist:

- PHP 8.4 or newer: [Requirements](#requirements).
- Classes are `final`, `Prepositioner` is `readonly`: [Final classes](#classes-are-final).
- `LanguageNotExistsException` extends `InvalidArgumentException`: [Exceptions](#exceptions).
- New, optional: the `Language` enum: [Language enum](#language-enum).
- Code elements and comments are no longer formatted: [Output changes](#output-changes).

## Requirements

- PHP 8.4 or newer (4.x ran on PHP 8.2+).

```json
{
    "require": {
        "php": "^8.4",
        "tomaj/prepositioner": "^5.0"
    }
}
```

## Classes are final

`Factory`, `Prepositioner`, `SlovakLanguage`, `CzechLanguage`, `RomanianLanguage`, `EmptyLanguage`, `LanguageNotExistsException` and `PrepositionerException` are `final`, and `Prepositioner` is a `readonly` class. Code that extended one of them must change.

A language based on a built-in one implements `LanguageInterface` and reuses the built-in list:

<!-- snippet: skip -->
```php
// 4.x
class MySlovakLanguage extends \Tomaj\Prepositioner\Language\SlovakLanguage
{
    public function prepositions(): array
    {
        return array_merge(parent::prepositions(), ['popri']);
    }
}

// 5.0
final class MySlovakLanguage implements \Tomaj\Prepositioner\Language\LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return [...new \Tomaj\Prepositioner\Language\SlovakLanguage()->prepositions(), 'popri'];
    }
}

$prepositioner = new \Tomaj\Prepositioner\Prepositioner(new MySlovakLanguage()->prepositions());
```

A subclass of `Prepositioner` becomes a wrapper:

<!-- snippet: skip -->
```php
// 4.x
class MyPrepositioner extends \Tomaj\Prepositioner\Prepositioner
{
    public function formatText(string $text): string
    {
        return trim(parent::formatText($text));
    }
}

// 5.0
final readonly class MyPrepositioner
{
    public function __construct(private \Tomaj\Prepositioner\Prepositioner $prepositioner) {}

    public function formatText(string $text): string
    {
        return trim($this->prepositioner->formatText($text));
    }
}
```

## Exceptions

Both exceptions implement the new `Tomaj\Prepositioner\PrepositionerExceptionInterface`, so one `catch` handles everything the package throws. `LanguageNotExistsException` now extends `InvalidArgumentException` (it extended `Exception`); `PrepositionerException` still extends `RuntimeException`. `catch (\Exception $e)` keeps working; only code that checks the exact parent class (`get_parent_class()`) is affected.

<!-- snippet: skip -->
```php
// 4.x
try {
    $text = Factory::build($language)->formatText($text);
} catch (LanguageNotExistsException | PrepositionerException $e) {
}

// 5.0
try {
    $text = Factory::build($language)->formatText($text);
} catch (PrepositionerExceptionInterface $e) {
}
```

## Language enum

Not breaking: `Factory::build('slovak')` still works. Built-in languages can also be passed as an enum case, and names are matched case-insensitively on every file system (in 4.x `Factory::build('SLOVAK')` failed on Linux unless the class had been loaded before).

<!-- snippet: skip -->
```php
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;

$prepositioner = Factory::build(Language::Slovak);
```

## Output changes

`formatText()` returns the content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and HTML comments unchanged; 4.x inserted `&nbsp;` there too, which broke inline JavaScript/CSS. Text outside these elements is formatted as before. If you stored formatted HTML and compare it with new output (caches, snapshot tests), expect differences inside these elements only.
