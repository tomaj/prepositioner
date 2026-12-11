# Examples

Every example is a small Composer project in [`examples/`](https://github.com/tomaj/prepositioner/blob/master/examples/README.md) with the code and the exact output it prints. CI runs them against each pull request, so the code on these pages works with the current version.

| Example | What it shows |
|---|---|
| [Basic usage](./basic) | Built-in languages, HTML, code blocks, escape markers, an own word list |
| [Latte filters](./latte) | Filters for plain text and trusted HTML in Nette/Latte templates |
| [Twig filters](./twig) | Filters for plain text and trusted HTML in Twig templates |
| [Custom language](./custom-language) | Own `LanguageInterface` implementations |
| [Error handling](./error-handling) | Unknown languages, malformed UTF-8, one `catch` for the package |

Shorter snippets for Laravel and Symfony are in the [guide examples](../guide/examples).
