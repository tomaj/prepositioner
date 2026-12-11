# Error handling

An unknown language name, a fallback to `Language::Empty` for unknown locales, malformed UTF-8, and one `catch (PrepositionerExceptionInterface)` that keeps the original text.

## Code

<<< @/../examples/error-handling/run.php

## Output

<<< @/../examples/error-handling/expected-output.txt{html}

Run it against this checkout:

```bash
examples/ci/recipe.sh error-handling
```

The [Examples workflow](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) runs it on every pull request and compares the output with `expected-output.txt`.
