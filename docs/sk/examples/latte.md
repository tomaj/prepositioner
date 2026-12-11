# Filtre pre Latte

Dva filtre pre Latte: `prepositions` najprv escapuje obyčajný text a vráti `Latte\Runtime\Html`, takže sa `&nbsp;` znova neescapuje; `prepositionsHtml` upraví HTML, ktorému dôverujete, tak ako je. Na vstup od používateľov nepoužívajte `|noescape`.

## Kód

<<< @/../examples/latte/run.php

## Výstup

<<< @/../examples/latte/expected-output.txt{html}

Spustenie nad aktuálnym kódom repozitára:

```bash
examples/ci/recipe.sh latte
```

[Workflow Examples](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) ho spúšťa pri každom pull requeste a porovnáva výstup s `expected-output.txt`.
