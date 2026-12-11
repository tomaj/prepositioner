# API Reference

Complete reference for all public classes and methods in the Prepositioner library.

::: info Namespace
All classes are under the `Tomaj\Prepositioner` namespace.
:::

## Prepositioner Class

The main class for text processing. It is `final readonly`: configure it through the constructor, wrap it if you need more behaviour.

### Constructor

<!-- snippet: skip -->

```php
public function __construct(array $prepositionsArray, string $escapeString = '#####')
```

Creates a new Prepositioner instance.

**Parameters:**
- `$prepositionsArray` (array<int, string>) - Array of prepositions to replace
- `$escapeString` (string, optional) - String used to escape prepositions that should not be replaced. Default: `'#####'`

**Example:**

```php
<?php

$prepositioner = new Prepositioner(['a', 'v', 'o']);
$prepositioner = new Prepositioner(['a', 'v', 'o'], '***'); // Custom escape string
```

### formatText()

<!-- snippet: skip -->

```php
public function formatText(string $text): string
```

Processes the input text and replaces spaces after prepositions with non-breaking spaces. HTML tags and attributes are kept; the content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and HTML comments is returned unchanged (since 5.0).

**Parameters:**
- `$text` (string) - The text to process

**Returns:**
- (string) - The processed text with non-breaking spaces

**Throws:**
- `PrepositionerException` - If regex processing fails (malformed UTF-8, pattern limits exceeded, etc.)

::: warning Breaking Change in v4.0
Since version 4.0, this method throws `PrepositionerException` on errors. Previously it returned the original text silently.
:::

**Example:**

```php
<?php

$prepositioner = new Prepositioner(['a', 'v']);
$result = $prepositioner->formatText('Text a more text v even more.');
// Returns: "Text a&nbsp;more text v&nbsp;even more."
```

**Error Handling:**

```php
<?php

use Tomaj\Prepositioner\PrepositionerException;

try {
    $result = $prepositioner->formatText($text);
} catch (PrepositionerException $e) {
    // Handle error
    error_log($e->getMessage());
}
```

## Factory Class

Factory for creating Prepositioner instances with built-in language support.

### build()

<!-- snippet: skip -->

```php
public static function build(Language|string $language, string $escapeString = '#####'): Prepositioner
```

Creates a Prepositioner instance for the specified language.

**Parameters:**
- `$language` (`Language|string`) - A `Language` enum case, or a language name: `'slovak'`, `'czech'`, `'romanian'`, `'empty'` (any letter case). Any other name is looked up as a custom class `Tomaj\Prepositioner\Language\<Name>Language`
- `$escapeString` (string, optional) - String used to escape prepositions. Default: `'#####'`

**Returns:**
- (Prepositioner) - A configured Prepositioner instance

**Throws:**
- `LanguageNotExistsException` - If the language class doesn't exist or doesn't implement `LanguageInterface`

**Example:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build(Language::Slovak);
$prepositioner = Factory::build('slovak');            // same, by name
$prepositioner = Factory::build('czech', '***'); // With custom escape string
```

**Error Handling:**

```php
<?php

use Tomaj\Prepositioner\LanguageNotExistsException;

try {
    $prepositioner = Factory::build('unknown');
} catch (LanguageNotExistsException $e) {
    // Language not found
    echo "Error: " . $e->getMessage();
}
```

## Language Enum

<!-- snippet: skip -->

```php
enum Language: string
{
    case Slovak = 'slovak';
    case Czech = 'czech';
    case Romanian = 'romanian';
    case Empty = 'empty';

    public static function fromName(string $name): ?self;
    public function definition(): LanguageInterface;
}
```

The languages that ship with the package (`Tomaj\Prepositioner\Language`, since 5.0).

- `fromName()` - case-insensitive lookup (`'Slovak'`, `'SLOVAK'`); `null` for an unknown name
- `definition()` - a new instance of the language class (`SlovakLanguage` …)

```php
<?php

use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;

$prepositioner = Factory::build(Language::Czech);

$userLocale = 'sk';
$language = Language::fromName($userLocale) ?? Language::Empty;
$prepositioner = Factory::build($language);
```

## Language Interface

Interface that all language classes must implement.

### LanguageInterface

```php
interface LanguageInterface
{
    /**
     * @return array<int, string>
     */
    public function prepositions(): array;
}
```

**Methods:**
- `prepositions()` - Returns an array of prepositions for the language

**Example Implementation:**

<!-- snippet: skip -->

```php
<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner\Language;

final class SlovakLanguage implements LanguageInterface
{
    #[\Override]
    public function prepositions(): array
    {
        return ['a', 'i', 'k', 'o', 'v', 'u', 'z', 's', /* ... */];
    }
}
```

## Built-in Language Classes

### SlovakLanguage

<!-- snippet: skip -->

```php
final class SlovakLanguage implements LanguageInterface
```

Slovak language implementation with 27 prepositions.

**Usage:**

```php
<?php

use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\Prepositioner;

$language = new SlovakLanguage();
$prepositioner = new Prepositioner($language->prepositions());

// Or use Factory:
$prepositioner = Factory::build('slovak');
```

**Prepositions:**
- 1-letter: a, i, k, o, v, u, z, s
- 2-letter: do, od, zo, ku, na, po, so, za, vo, či
- 3-letter: cez, pre, nad, pod, pri
- 4-letter: spod, pred, skrz

### CzechLanguage

<!-- snippet: skip -->

```php
final class CzechLanguage implements LanguageInterface
```

Czech language implementation with 19 prepositions.

**Usage:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('czech');
```

**Prepositions:**
- 1-letter: a, i, k, o, v, u, z, s
- 2-letter: do, na, od, po, ze, ku
- 3+-letter: nad, pod, př, před, při

### RomanianLanguage

<!-- snippet: skip -->

```php
final class RomanianLanguage implements LanguageInterface
```

Romanian language implementation with 16 prepositions.

**Usage:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('romanian');
```

**Prepositions:**
- 2-letter: cu, de, în, la, pe
- 3-letter: cât, pro
- 4-letter: fără, până, prin, spre
- 5-letter: între, peste
- 6-letter: dintre, pentru

### EmptyLanguage

<!-- snippet: skip -->

```php
final class EmptyLanguage implements LanguageInterface
```

A language implementation with no prepositions. Useful for testing or when you need a Prepositioner instance that doesn't modify text.

**Usage:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('empty');
$result = $prepositioner->formatText('Any text'); // Returns unchanged
```

## Exception Classes

Every exception the package throws implements `PrepositionerExceptionInterface` (extends `\Throwable`), so one `catch` handles all of them:

```php
<?php

use Tomaj\Prepositioner\PrepositionerExceptionInterface;

$language = 'slovak';
try {
    $result = Factory::build($language)->formatText($text);
} catch (PrepositionerExceptionInterface $e) {
    // unknown language or a regex failure
}
```

### PrepositionerException

<!-- snippet: skip -->

```php
final class PrepositionerException extends \RuntimeException implements PrepositionerExceptionInterface
```

Thrown when regex processing fails in the `formatText()` method.

**Common causes:**
- Malformed UTF-8 in input text
- Pattern backtrack limit exceeded
- Pattern recursion limit exceeded
- PCRE JIT stack limit exceeded

**Example:**

```php
<?php

use Tomaj\Prepositioner\PrepositionerException;

try {
    $result = $prepositioner->formatText($text);
} catch (PrepositionerException $e) {
    // Error message includes specific PCRE error details
    error_log('Regex error: ' . $e->getMessage());
}
```

### LanguageNotExistsException

<!-- snippet: skip -->

```php
final class LanguageNotExistsException extends \InvalidArgumentException implements PrepositionerExceptionInterface
```

Thrown by `Factory::build()` when:
- The language class doesn't exist
- The class doesn't implement `LanguageInterface`

**Example:**

```php
<?php

use Tomaj\Prepositioner\LanguageNotExistsException;

try {
    $prepositioner = Factory::build('nonexistent');
} catch (LanguageNotExistsException $e) {
    echo "Language not found: " . $e->getMessage();
}
```

## Type Definitions

### Preposition Array

```text
array<int, string>
```

An indexed array of preposition strings. Used in:
- `Prepositioner::__construct()`
- `LanguageInterface::prepositions()`

**Example:**

<!-- snippet: skip -->

```php
['a', 'v', 'o', 'z', 's']
```

## Constants

The library does not define any public constants. The default escape string `'#####'` can be overridden in the constructor.

## Static Methods

### Factory::build()

The main public static method in the library (the other one is `Language::fromName()`). See [Factory Class](#factory-class) above.

## Namespace Structure

```
Tomaj\Prepositioner\
├── Prepositioner                    (main class, final readonly)
├── Factory                          (factory class)
├── Language                         (enum of the built-in languages)
├── PrepositionerExceptionInterface  (implemented by every exception)
├── PrepositionerException           (exception)
├── LanguageNotExistsException       (exception)
└── Language\
    ├── LanguageInterface            (interface)
    ├── SlovakLanguage               (implementation)
    ├── CzechLanguage                (implementation)
    ├── RomanianLanguage             (implementation)
    └── EmptyLanguage                (implementation)
```

## PHP Version Compatibility

- **PHP 8.4+** required (as of version 5.0.0)
- Uses strict types: `declare(strict_types=1);`
- All methods have proper type hints

## Best Practices

::: tip Creating Instances
**Recommended:** Use Factory for built-in languages

```php
$prepositioner = Factory::build('slovak');
```

**Advanced:** Direct instantiation for custom prepositions

```php
$prepositioner = new Prepositioner(['custom', 'prepositions']);
```
:::

### Error Handling

::: warning Always Use Try-Catch
Always wrap `formatText()` in try-catch when processing user input:

```php
try {
    $result = $prepositioner->formatText($userInput);
} catch (PrepositionerException $e) {
    $result = $userInput; // Fallback to original
}
```
:::

### Reusing Instances

Create one instance and reuse it for multiple texts:

```php
$prepositioner = Factory::build('slovak');
$articles = [(object) ['content' => 'Text v článku'], (object) ['content' => 'a ďalší']];

foreach ($articles as $article) {
    $article->content = $prepositioner->formatText($article->content);
}
```

### Thread Safety

::: tip Stateless After Construction
Prepositioner instances are stateless after construction and safe to use across multiple threads or processes.
:::
