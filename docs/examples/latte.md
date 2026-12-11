# Latte filters

Two Latte filters: `prepositions` escapes plain text first and returns `Latte\Runtime\Html`, so the `&nbsp;` is not escaped again; `prepositionsHtml` formats HTML you trust as it is. Do not use `|noescape` on user input.

## Code

<<< @/../examples/latte/run.php

## Output

<<< @/../examples/latte/expected-output.txt{html}

Run it against this checkout:

```bash
examples/ci/recipe.sh latte
```

The [Examples workflow](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) runs it on every pull request and compares the output with `expected-output.txt`.
