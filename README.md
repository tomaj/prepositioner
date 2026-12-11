<img src="docs/public/logo.svg" alt="" width="72" height="72" align="left">

# Prepositioner

**Binds short prepositions to the following word with a non-breaking space in Slovak, Czech and Romanian text and HTML.**

**Documentation: https://tomaj.github.io/prepositioner/**

[Getting started](https://tomaj.github.io/prepositioner/guide/getting-started) · [Languages](https://tomaj.github.io/prepositioner/guide/languages) · [Examples](https://tomaj.github.io/prepositioner/guide/examples) · [API reference](https://tomaj.github.io/prepositioner/api/reference) · [Changelog](https://tomaj.github.io/prepositioner/changelog)

[![Latest Stable Version](https://img.shields.io/packagist/v/tomaj/prepositioner.svg)](https://packagist.org/packages/tomaj/prepositioner)
[![CI](https://github.com/tomaj/prepositioner/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/tomaj/prepositioner/actions/workflows/ci.yml?query=branch%3Amaster)
[![Coverage Status](https://coveralls.io/repos/github/tomaj/prepositioner/badge.svg?branch=master)](https://coveralls.io/github/tomaj/prepositioner?branch=master)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](https://phpstan.org/)
[![OpenSSF Scorecard](https://api.securityscorecards.dev/projects/github.com/tomaj/prepositioner/badge)](https://scorecard.dev/viewer/?uri=github.com/tomaj/prepositioner)
[![Documentation](https://img.shields.io/badge/docs-online-4f46e5.svg)](https://tomaj.github.io/prepositioner/)
[![License](https://img.shields.io/packagist/l/tomaj/prepositioner.svg)](LICENSE)
[![PHP Version](https://img.shields.io/badge/php-%5E8.4-777bb4.svg)](https://www.php.net/)

## What is Prepositioner?

Slovak and Czech typography does not allow a one-letter preposition or conjunction (`v`, `k`, `s`, `a`, `i` …) at the end of a line. Prepositioner replaces the space after such words with `&nbsp;`, so the browser moves them to the next line together with the following word:

- built-in lists for **Slovak**, **Czech** and **Romanian**, or your own list of words,
- HTML-aware: tags and attributes stay untouched, and the content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and comments is left as it is,
- Unicode-aware and case-insensitive (`V`, `Či`, `În`), handles consecutive prepositions (`a v dome`),
- no runtime dependencies.

## Installation

Requires PHP 8.4 or newer.

```bash
composer require tomaj/prepositioner
```

## Usage

```php
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;

$prepositioner = Factory::build(Language::Slovak);

echo $prepositioner->formatText('<p>Stretneme sa v sobotu a v nedeľu.</p>');
// <p>Stretneme sa v&nbsp;sobotu a&nbsp;v&nbsp;nedeľu.</p>
```

Framework integrations (Nette/Latte, Twig, Laravel, Symfony), custom word lists, escaping single words, adding a language and the full API are described in the **[documentation](https://tomaj.github.io/prepositioner/)**. Upgrading from an older major version: [UPGRADE-5.0.md](UPGRADE-5.0.md), [UPGRADE-4.0.md](UPGRADE-4.0.md).

## Contributing

Contributions are welcome, new languages especially. See [CONTRIBUTING.md](CONTRIBUTING.md) and the [Code of Conduct](CODE_OF_CONDUCT.md).

## Security

Do not report security vulnerabilities in public issues. See [SECURITY.md](SECURITY.md); it also explains why `formatText()` is not an HTML sanitizer.

## License

MIT. See [LICENSE](LICENSE).
