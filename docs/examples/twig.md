# Twig filters

Two Twig filters: `prepositions` uses `pre_escape` and `is_safe`, so Twig escapes the text before formatting and keeps the `&nbsp;`; `prepositions_html` formats HTML you trust.

## Code

<<< @/../examples/twig/run.php

## Output

<<< @/../examples/twig/expected-output.txt{html}

Run it against this checkout:

```bash
examples/ci/recipe.sh twig
```

The [Examples workflow](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) runs it on every pull request and compares the output with `expected-output.txt`.
