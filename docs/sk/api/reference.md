# Referencia API

Úplný prehľad všetkých verejných tried a metód knižnice Prepositioner.

::: info Menný priestor
Všetky triedy sú v mennom priestore `Tomaj\Prepositioner`.
:::

## Trieda Prepositioner

Hlavná trieda na spracovanie textu. Je `final readonly`: nastavíte ju cez konštruktor, ak potrebujete iné správanie, obaľte ju vlastnou triedou.

### Konštruktor

<!-- snippet: skip -->

```php
public function __construct(array $prepositionsArray, string $escapeString = '#####')
```

Vytvorí novú inštanciu Prepositionera.

**Parametre:**
- `$prepositionsArray` (array<int, string>) – pole predložiek, za ktoré sa má vložiť nezalomiteľná medzera
- `$escapeString` (string, nepovinný) – reťazec, ktorým sa označia predložky, ktoré sa nahradiť nemajú. Predvolená hodnota: `'#####'`

**Príklad:**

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

Spracuje vstupný text a medzery za predložkami nahradí nezalomiteľnými medzerami. HTML značky a atribúty zachová; obsah `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` a HTML komentárov vráti bez zmeny (od verzie 5.0).

**Parametre:**
- `$text` (string) – text na spracovanie

**Vracia:**
- (string) – spracovaný text s nezalomiteľnými medzerami

**Vyhadzuje:**
- `PrepositionerException` – ak spracovanie regulárnym výrazom zlyhá (neplatné UTF-8, prekročené limity vzoru a podobne)

::: warning Nekompatibilná zmena vo verzii 4.0
Od verzie 4.0 táto metóda pri chybe vyhodí `PrepositionerException`. Predtým potichu vrátila pôvodný text.
:::

**Príklad:**

```php
<?php

$prepositioner = new Prepositioner(['a', 'v']);
$result = $prepositioner->formatText('Text a more text v even more.');
// Returns: "Text a&nbsp;more text v&nbsp;even more."
```

**Spracovanie chýb:**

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

## Trieda Factory

Továreň na vytváranie inštancií Prepositionera so vstavanou podporou jazykov.

### build()

<!-- snippet: skip -->

```php
public static function build(Language|string $language, string $escapeString = '#####'): Prepositioner
```

Vytvorí inštanciu Prepositionera pre zadaný jazyk.

**Parametre:**
- `$language` (`Language|string`) – prípad enumu `Language` alebo názov jazyka: `'slovak'`, `'czech'`, `'romanian'`, `'empty'` (na veľkosti písmen nezáleží). Iný názov sa hľadá ako vlastná trieda `Tomaj\Prepositioner\Language\<Názov>Language`
- `$escapeString` (string, nepovinný) – reťazec na označenie predložiek, ktoré sa nahradiť nemajú. Predvolená hodnota: `'#####'`

**Vracia:**
- (Prepositioner) – nakonfigurovanú inštanciu Prepositionera

**Vyhadzuje:**
- `LanguageNotExistsException` – ak trieda jazyka neexistuje alebo neimplementuje `LanguageInterface`

**Príklad:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build(Language::Slovak);
$prepositioner = Factory::build('slovak');            // same, by name
$prepositioner = Factory::build('czech', '***'); // With custom escape string
```

**Spracovanie chýb:**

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

## Enum Language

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

Jazyky, ktoré sú súčasťou balíka (`Tomaj\Prepositioner\Language`, od verzie 5.0).

- `fromName()` – vyhľadá jazyk podľa názvu bez ohľadu na veľkosť písmen (`'Slovak'`, `'SLOVAK'`); pre neznámy názov vráti `null`
- `definition()` – nová inštancia triedy jazyka (`SlovakLanguage` …)

```php
<?php

use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;

$prepositioner = Factory::build(Language::Czech);

$userLocale = 'sk';
$language = Language::fromName($userLocale) ?? Language::Empty;
$prepositioner = Factory::build($language);
```

## Rozhranie jazyka

Rozhranie, ktoré musia implementovať všetky triedy jazykov.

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

**Metódy:**
- `prepositions()` – vráti pole predložiek daného jazyka

**Príklad implementácie:**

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

## Vstavané triedy jazykov

### SlovakLanguage

<!-- snippet: skip -->

```php
final class SlovakLanguage implements LanguageInterface
```

Implementácia slovenčiny s 27 predložkami a spojkami.

**Použitie:**

```php
<?php

use Tomaj\Prepositioner\Language\SlovakLanguage;
use Tomaj\Prepositioner\Prepositioner;

$language = new SlovakLanguage();
$prepositioner = new Prepositioner($language->prepositions());

// Or use Factory:
$prepositioner = Factory::build('slovak');
```

**Predložky:**
- 1 písmeno: a, i, k, o, v, u, z, s
- 2 písmená: do, od, zo, ku, na, po, so, za, vo, či
- 3 písmená: cez, pre, nad, pod, pri
- 4 písmená: spod, pred, skrz

### CzechLanguage

<!-- snippet: skip -->

```php
final class CzechLanguage implements LanguageInterface
```

Implementácia češtiny s 19 predložkami a spojkami.

**Použitie:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('czech');
```

**Predložky:**
- 1 písmeno: a, i, k, o, v, u, z, s
- 2 písmená: do, na, od, po, ze, ku
- 3 a viac písmen: nad, pod, př, před, při

### RomanianLanguage

<!-- snippet: skip -->

```php
final class RomanianLanguage implements LanguageInterface
```

Implementácia rumunčiny so 16 predložkami.

**Použitie:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('romanian');
```

**Predložky:**
- 2 písmená: cu, de, în, la, pe
- 3 písmená: cât, pro
- 4 písmená: fără, până, prin, spre
- 5 písmen: între, peste
- 6 písmen: dintre, pentru

### EmptyLanguage

<!-- snippet: skip -->

```php
final class EmptyLanguage implements LanguageInterface
```

Implementácia jazyka bez predložiek. Hodí sa do testov alebo vtedy, keď potrebujete inštanciu Prepositionera, ktorá text nemení.

**Použitie:**

```php
<?php

use Tomaj\Prepositioner\Factory;

$prepositioner = Factory::build('empty');
$result = $prepositioner->formatText('Any text'); // Returns unchanged
```

## Výnimky

Každá výnimka, ktorú balík vyhodí, implementuje `PrepositionerExceptionInterface` (rozširuje `\Throwable`), takže všetky zachytíte jedným `catch`:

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

Vyhodí ju metóda `formatText()`, keď zlyhá spracovanie regulárnym výrazom.

**Časté príčiny:**
- neplatné UTF-8 vo vstupnom texte,
- prekročený limit backtrackingu,
- prekročený limit rekurzie,
- prekročený limit zásobníka PCRE JIT.

**Príklad:**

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

Vyhodí ju `Factory::build()`, keď:
- trieda jazyka neexistuje,
- trieda neimplementuje `LanguageInterface`.

**Príklad:**

```php
<?php

use Tomaj\Prepositioner\LanguageNotExistsException;

try {
    $prepositioner = Factory::build('nonexistent');
} catch (LanguageNotExistsException $e) {
    echo "Language not found: " . $e->getMessage();
}
```

## Definície typov

### Pole predložiek

```text
array<int, string>
```

Indexované pole reťazcov s predložkami. Používa sa v:
- `Prepositioner::__construct()`
- `LanguageInterface::prepositions()`

**Príklad:**

<!-- snippet: skip -->

```php
['a', 'v', 'o', 'z', 's']
```

## Konštanty

Knižnica nedefinuje žiadne verejné konštanty. Predvolený escapovací reťazec `'#####'` môžete zmeniť v konštruktore.

## Statické metódy

### Factory::build()

Hlavná verejná statická metóda v knižnici (druhá je `Language::fromName()`). Pozrite si [triedu Factory](#trieda-factory) vyššie.

## Štruktúra menných priestorov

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

## Kompatibilita s verziami PHP

- vyžaduje **PHP 8.4+** (od verzie 5.0.0),
- používa striktné typy: `declare(strict_types=1);`,
- všetky metódy majú typové deklarácie.

## Odporúčania

::: tip Vytváranie inštancií
**Odporúčané:** pre vstavané jazyky použite `Factory`

```php
$prepositioner = Factory::build('slovak');
```

**Pokročilé:** priame vytvorenie inštancie s vlastnými predložkami

```php
$prepositioner = new Prepositioner(['custom', 'prepositions']);
```
:::

### Spracovanie chýb

::: warning Vždy použite try-catch
Pri spracovaní vstupu od používateľov vždy obaľte `formatText()` blokom try-catch:

```php
try {
    $result = $prepositioner->formatText($userInput);
} catch (PrepositionerException $e) {
    $result = $userInput; // Fallback to original
}
```
:::

### Opakované použitie inštancií

Vytvorte jednu inštanciu a použite ju pre viac textov:

```php
$prepositioner = Factory::build('slovak');
$articles = [(object) ['content' => 'Text v článku'], (object) ['content' => 'a ďalší']];

foreach ($articles as $article) {
    $article->content = $prepositioner->formatText($article->content);
}
```

### Bezpečnosť pri súbežnom behu

::: tip Bez stavu po vytvorení
Inštancie Prepositionera po vytvorení nemajú žiadny meniaci sa stav, takže ich môžete bezpečne používať vo viacerých vláknach či procesoch.
:::
