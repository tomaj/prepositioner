# Časté otázky

## Prečo `&nbsp;` a nie znak U+00A0?

`formatText()` je určená pre HTML, kde je entita viditeľná v zdrojovom kóde, prežije editory, ktoré normalizujú medzery, a nezávisí od kódovania výstupu. Ak potrebujete samotný znak (obyčajný text, predmet e-mailu, PDF), výsledok prekonvertujte:

```php
$result = str_replace('&nbsp;', "\u{00A0}", $prepositioner->formatText('Ideme v sobotu.'));

echo bin2hex($result);
```

<!-- snippet: output -->

```text
4964656d652076c2a0736f626f74752e
```

## Môžem výstup vypísať bez escapovania?

Iba ak to platilo aj o vstupe. `formatText()` zachová značky, ktoré dostane, takže nie je sanitizér. Obyčajný text najprv escapujte (`htmlspecialchars()`) a HTML od používateľov pred úpravou prečistite sanitizérom HTML. Príklady pre [Latte](./examples/latte) a [Twig](./examples/twig) ukazujú filtre pre oba prípady.

## Menia sa HTML atribúty a kód?

Nie. Predložka sa nahradí, iba ak najbližšie `>` nasleduje až za `<`, takže hodnoty atribútov (`<a href="/v/k">`) zostanú bez zmeny, a obsah `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` a HTML komentárov sa preskočí (pozrite [Ako to funguje](./guide/how-it-works#kod-a-predformatovane-elementy)).

```php
echo $prepositioner->formatText('<a title="a v k" href="/v/k">v meste</a> <code>a = v</code>');
```

<!-- snippet: output -->

```text
<a title="a v k" href="/v/k">v&nbsp;meste</a> <code>a = v</code>
```

## Môžem text upraviť dvakrát?

Áno. Druhé spustenie dá rovnaký výsledok, pretože za predložkou, za ktorou už je `&nbsp;`, už nenasleduje medzera.

```php
$once = $prepositioner->formatText('a v dome');

echo $prepositioner->formatText($once) === $once ? 'same' : 'different';
```

<!-- snippet: output -->

```text
same
```

## Ako ponechám jednu predložku bez zmeny?

Obaľte ju escapovacím reťazcom (predvolene `#####`, prípadne druhý argument konštruktora a `Factory::build()`): `#####a#####` sa vypíše ako `a` s obyčajnou medzerou za ním.

## Aké je to rýchle?

Nad textom sa spustí niekoľko regulárnych výrazov, takže čas rastie s dĺžkou textu; článok sa spracuje za niekoľko milisekúnd. `Prepositioner` vytvorte raz a používajte opakovane a veľkosť nedôveryhodného vstupu obmedzte. Veľmi dlhé vstupy môžu naraziť na limity PCRE (`pcre.backtrack_limit`); `formatText()` potom vyhodí `PrepositionerException`, pozrite [Spracovanie chýb](./examples/error-handling).

## Môj jazyk chýba

Odovzdajte vlastný zoznam do `new Prepositioner([...])` alebo implementujte `LanguageInterface` ([príklad](./examples/custom-language)). Ak ho chcete pridať do balíka, postupujte podľa návodu [Pridanie jazyka](./guide/adding-language).
