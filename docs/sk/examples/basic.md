# Základné použitie

Vstavané jazyky (ako prípad enumu aj podľa názvu), HTML s atribútmi a blokom kódu, veľké písmená a viac predložiek za sebou, escapovacie značky a vlastný zoznam slov.

## Kód

<<< @/../examples/basic/run.php

## Výstup

<<< @/../examples/basic/expected-output.txt{html}

Spustenie nad aktuálnym kódom repozitára:

```bash
examples/ci/recipe.sh basic
```

[Workflow Examples](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) ho spúšťa pri každom pull requeste a porovnáva výstup s `expected-output.txt`.
