# Vlastný jazyk

Jazyk, ktorý nie je vstavaný (poľština), a vstavaný zoznam rozšírený o skratky; oboje ako implementácie `LanguageInterface` odovzdané triede `Prepositioner`.

## Kód

<<< @/../examples/custom-language/run.php

## Výstup

<<< @/../examples/custom-language/expected-output.txt{html}

Spustenie nad aktuálnym kódom repozitára:

```bash
examples/ci/recipe.sh custom-language
```

[Workflow Examples](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) ho spúšťa pri každom pull requeste a porovnáva výstup s `expected-output.txt`.
