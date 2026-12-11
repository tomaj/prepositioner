# Basic usage

Built-in languages (as an enum case or by name), HTML with attributes and a code block, upper-case and consecutive prepositions, escape markers and an own word list.

## Code

<<< @/../examples/basic/run.php

## Output

<<< @/../examples/basic/expected-output.txt{html}

Run it against this checkout:

```bash
examples/ci/recipe.sh basic
```

The [Examples workflow](https://github.com/tomaj/prepositioner/blob/master/.github/workflows/examples.yml) runs it on every pull request and compares the output with `expected-output.txt`.
