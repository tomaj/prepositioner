# Filtre pre Twig

Dva filtre pre Twig: `prepositions` používa `pre_escape` a `is_safe`, takže Twig text pred úpravou escapuje a `&nbsp;` zachová; `prepositions_html` upraví HTML, ktorému dôverujete.

## Kód

<<< @/../examples/twig/run.php

## Výstup

<<< @/../examples/twig/expected-output.txt{html}

Spustenie nad aktuálnym kódom repozitára:

```bash
examples/ci/recipe.sh twig
```

[Workflow Examples](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) ho spúšťa pri každom pull requeste a porovnáva výstup s `expected-output.txt`.
