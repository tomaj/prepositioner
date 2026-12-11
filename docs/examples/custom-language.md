# Custom language

A language that is not built in (Polish) and a built-in list extended with abbreviations, both as `LanguageInterface` implementations passed to `Prepositioner`.

## Code

<<< @/../examples/custom-language/run.php

## Output

<<< @/../examples/custom-language/expected-output.txt{html}

Run it against this checkout:

```bash
examples/ci/recipe.sh custom-language
```

The [Examples workflow](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) runs it on every pull request and compares the output with `expected-output.txt`.
