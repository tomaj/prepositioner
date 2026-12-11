# Examples

Runnable examples of tomaj/prepositioner. Each folder is a small Composer project with a `run.php`, an `e2e.sh` and the `expected-output.txt` the script must print. The [Examples workflow](../.github/workflows/examples.yml) runs every example against the code of the pull request; the documentation shows them at https://tomaj.github.io/prepositioner/examples/.

| Example | What it shows |
|---|---|
| [basic](basic/) | Built-in languages, HTML, code blocks, escape markers, an own word list |
| [latte](latte/) | Latte filters for plain text and trusted HTML |
| [twig](twig/) | Twig filters for plain text and trusted HTML |
| [custom-language](custom-language/) | Own `LanguageInterface` implementations |
| [error-handling](error-handling/) | Unknown languages, malformed UTF-8, one `catch` for the package |

Run one against this checkout (copies it to a temporary directory first):

```bash
examples/ci/recipe.sh basic
```

Or on its own with the released package: `cd examples/basic && composer install && php run.php` (switch `"tomaj/prepositioner": "dev-master"` to `"^5.0"` once 5.0.0 is released).
