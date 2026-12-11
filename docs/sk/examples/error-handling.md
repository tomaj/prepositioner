# Spracovanie chýb

Neznámy názov jazyka, náhradný `Language::Empty` pre neznáme lokality, neplatné UTF-8 a jeden `catch (PrepositionerExceptionInterface)`, ktorý ponechá pôvodný text.

## Kód

<<< @/../examples/error-handling/run.php

## Výstup

<<< @/../examples/error-handling/expected-output.txt{html}

Spustenie nad aktuálnym kódom repozitára:

```bash
examples/ci/recipe.sh error-handling
```

[Workflow Examples](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) ho spúšťa pri každom pull requeste a porovnáva výstup s `expected-output.txt`.
