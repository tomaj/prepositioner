# Change Log
All notable changes to this project will be documented in this file.
Updates should follow the [Keep a CHANGELOG](http://keepachangelog.com/) principles.

## [Unreleased][unreleased]

### Added
- Documentation site at the shared baseline: runnable examples in `examples/` (basic usage, Latte and Twig filters, custom language, error handling) run by a new Examples workflow and shown on the site, FAQ, upgrade and security pages in English and Slovak, a sitemap; every PHP snippet in the README, `UPGRADE-*.md` and the docs is run (and its documented output compared) by `tests/DocsSnippetsTest.php`; the docs workflow checks links and `npm audit` on every pull request and deploys only after CI succeeds on `master` ([#24](https://github.com/tomaj/prepositioner/issues/24))
- `Tomaj\Prepositioner\Language` enum of the built-in languages; `Factory::build()` accepts a `Language` case as well as a name, and built-in names are matched case-insensitively on every file system (`build('SLOVAK')` used to work only where the file system ignores case) ([#22](https://github.com/tomaj/prepositioner/issues/22))
- `PrepositionerExceptionInterface`, implemented by every exception of the package, to catch them all with one type ([#22](https://github.com/tomaj/prepositioner/issues/22))
- Documentation site at https://tomaj.github.io/prepositioner/ (VitePress, deployed to GitHub Pages) ([#11](https://github.com/tomaj/prepositioner/pull/11))
- Versioned documentation: a version menu and `docs-archive/<major>.x` branches for older majors ([#12](https://github.com/tomaj/prepositioner/pull/12))
- Slovak translation of the documentation site ([#28](https://github.com/tomaj/prepositioner/issues/28))

### Changed
- Project files at the shared baseline: README with the baseline badges and a minimal example (framework integrations live in the docs), `UPGRADE-4.0.md` (moved out of the README), `RELEASING.md`, `.editorconfig`, YAML issue forms (bug, feature, language support), PR template, `SECURITY.md` with private reporting, 14-day acknowledgement and coordinated disclosure; `composer.json` has `homepage` and `support.docs`, the `archive` block is gone and `.gitattributes` is the only export list (the dist archive now includes `CHANGELOG.md` and the `UPGRADE-*.md` files) ([#18](https://github.com/tomaj/prepositioner/issues/18))
- **BREAKING CHANGE**: All classes are `final` (`Factory`, `Prepositioner`, the language classes and both exceptions) and `Prepositioner` is `readonly`. Implement `LanguageInterface` instead of extending a language class, wrap `Prepositioner` instead of extending it; see `UPGRADE-5.0.md` ([#22](https://github.com/tomaj/prepositioner/issues/22))
- **BREAKING CHANGE**: `LanguageNotExistsException` extends `InvalidArgumentException` instead of `Exception` (still an `Exception`, so existing `catch` blocks keep working) ([#22](https://github.com/tomaj/prepositioner/issues/22))
- **BREAKING CHANGE**: Minimum PHP version is now 8.4 ([#21](https://github.com/tomaj/prepositioner/issues/21))
- **BREAKING CHANGE**: `formatText()` no longer inserts `&nbsp;` into the content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and HTML comments, which broke inline JavaScript/CSS and changed code samples. The HTML output changes inside these elements only; regenerate stored or cached output and snapshot tests that compare it, see `UPGRADE-5.0.md` (Output changes) ([#29](https://github.com/tomaj/prepositioner/issues/29))
- Code style is checked with PHP-CS-Fixer (PER-CS + PHP 8.4 migration) instead of PHP_CodeSniffer; PHPStan also analyses the tests with bleeding edge, deprecation and PHPUnit rules; Rector added; Composer scripts renamed to the shared set (`cs` → `phpcs`, new `rector`, `rector-fix`, `phpunit`, `coverage`; `check-all` removed) ([#20](https://github.com/tomaj/prepositioner/issues/20))
- Tests: PHPUnit 13 and Infection 0.35; `phpunit.xml` fails on notices, deprecations, PHPUnit deprecations/notices/warnings and an empty suite; CI requires 95 % statement coverage on PHP 8.6 ([#23](https://github.com/tomaj/prepositioner/issues/23))
- CI at the shared baseline: separate jobs for the PHP matrix (8.4, 8.4 `--prefer-lowest`, 8.5, 8.6, nightly 8.7), code style, PHPStan, Rector, `composer audit` and Infection; statement coverage ≥ 90 % on PHP 8.6 uploaded to Coveralls (CodeClimate removed); every action pinned to a commit SHA; new `release.yml` (GitHub release with notes from this file, source archives and build provenance), CodeQL and OpenSSF Scorecard workflows; Dependabot weekly with grouped updates, including the docs toolchain ([#19](https://github.com/tomaj/prepositioner/issues/19))
- CI tests PHP 8.6 and runs PHP 8.7 (nightly) without failing the build; `shivammathur/setup-php` is pinned to a commit
- Updated the GitHub Actions used by CI and the docs deployment (`actions/checkout` 7, `actions/configure-pages` 6, `actions/upload-pages-artifact` 5, `actions/deploy-pages` 5)

### Fixed
- Docs toolchain: `vitepress` pinned to 1.6.4 with `vite` overridden to `^6.4.5` and `esbuild` 0.28.2, which clears the open vite/esbuild Dependabot alerts in `docs/package-lock.json` ([#26](https://github.com/tomaj/prepositioner/issues/26))
- `formatText()` runs in linear time on long texts; it used to slow down quadratically on long texts without HTML tags, and a long run of whitespace inside a tag made it throw `PrepositionerException` (backtrack limit). The output is unchanged ([#47](https://github.com/tomaj/prepositioner/issues/47))

## [4.0.0] - 2026-10-01

### Changed
- **BREAKING**: Minimum PHP version is now 8.2
- **BREAKING**: All regex patterns now use `/u` modifier for proper Unicode/UTF-8 support
- **BREAKING**: `Prepositioner::formatText()` now throws `PrepositionerException` on regex errors (previously returned original text silently)
- **BREAKING**: `Factory::build()` now validates that language classes implement `LanguageInterface` and throws exception with clearer message
- Updated coding standard from PSR-2 to PSR-12
- Modernized CI/CD pipeline with single unified workflow
- Updated all development dependencies to latest versions
- Switched from Travis CI to GitHub Actions
- Improved type hints in Prepositioner class (array and string types)

### Added
- LICENSE file (MIT, 2014-2026)
- CHANGELOG.md following Keep a Changelog format
- CONTRIBUTING.md with development guidelines
- SECURITY.md with security policy
- CODE_OF_CONDUCT.md (Contributor Covenant 2.1)
- Dependabot configuration for automated dependency updates
- GitHub issue templates (bug report, feature request, language support) with config linking to security policy
- GitHub pull request template
- .gitattributes for cleaner distribution archives
- Composer scripts for development workflow (test, cs, phpstan, infection, check, check-all)
- Composer archive configuration to exclude development files
- PHPStan static analysis with level max and strict rules
- Comprehensive CI workflow testing PHP 8.2, 8.3, 8.4, and 8.5
- Mutation testing with Infection (95% MSI threshold, 100% achieved)
- Separate CI job for mutation testing
- Automated security auditing with `composer audit`
- `PrepositionerException` class for proper error handling
- Unicode support: prepositions with diacritics and capital letters outside ASCII now work correctly (e.g., "Či", "În")
- Proper escaping: `preg_quote()` is now used for all prepositions and escape strings
- Comprehensive integration tests with real sentences in Slovak, Czech, and Romanian
- Exception handling tests for regex errors and invalid language classes
- Robustness tests: idempotence, text loss prevention, HTML preservation, long inputs, invalid UTF-8 handling
- Property-based tests with data providers for edge case coverage
- `LanguageTestCase` abstract base class for easier language addition with automatic contract verification
- Integration examples for Nette/Latte, Twig, Laravel, and Symfony in README
- Detailed language addition guide in CONTRIBUTING

### Fixed
- Updated phpunit.xml configuration for PHPUnit 11 compatibility
- Fixed typos in README (Installation, occurrences, outside, missing semicolon)
- Added missing badges to README (CI, Packagist, PHP version, license, downloads)
- Added upgrade guide from 3.x to 4.x in README
- Fixed PSR-12 compliance issues across codebase

## [3.0.0] - 2020-12-03

### Changed
- **BREAKING**: Minimum PHP version is now 7.2
- **BREAKING**: Language classes and `LanguageInterface` moved from the `Tomaj\Prepositioner` namespace to `Tomaj\Prepositioner\Language` (e.g. `Tomaj\Prepositioner\Language\SlovakLanguage`). Custom languages must implement `Tomaj\Prepositioner\Language\LanguageInterface`, and must live in that namespace to be found by `Factory::build()`
- **BREAKING**: `declare(strict_types=1);` in all files; `Prepositioner::formatText()` declares a `string` return type
- CI moved from Travis CI to GitHub Actions

### Added
- Added `EmptyLanguage` class for cases without prepositions
- Added language-specific test classes

## [2.2.0] - 2019-11-25

### Changed
- Respect opening quotation marks in text processing (#4)

## [2.1.0] - 2019-06-20

### Added
- Added Romanian language support (#3)

## [2.0.0] - 2018-08-08

### Added
- Czech language support (`Factory::build('czech')`) ([#2](https://github.com/tomaj/prepositioner/pull/2))

### Changed
- **BREAKING**: Minimum PHP version is now 7.0
- **BREAKING**: Scalar type hints on `Factory::build()`, `Prepositioner::__construct()` and `Prepositioner::formatText()`; `LanguageInterface::prepositions()` declares an `array` return type, so custom language classes must add `: array`
- License changed from LGPL to MIT

## [1.1.3] - 2014-07-25

### Changed
- Removed multiple-syllable prepositions to improve accuracy

## [1.1.2] - 2014-07-04

### Added
- Added Factory support for creating Prepositioner with custom escape string

## [1.1.1] - 2014-07-03

### Fixed
- Fixed bug with multiple consecutive prepositions in sequence

## [1.1.0] - 2014-07-03

### Added
- Added ability to escape prepositions that should not be replaced with `&nbsp;`
- Prepositions can be wrapped with escape markers to prevent replacement

## [1.0.0] - 2014-06-26

### Added
- Initial release
- Slovak language support
- Factory pattern for building prepositioners
- HTML content support
- Automatic replacement of spaces after single-letter prepositions with `&nbsp;`

[unreleased]: https://github.com/tomaj/prepositioner/compare/4.0.0...HEAD
[4.0.0]: https://github.com/tomaj/prepositioner/compare/3.0.0...4.0.0
[3.0.0]: https://github.com/tomaj/prepositioner/compare/2.2.0...3.0.0
[2.2.0]: https://github.com/tomaj/prepositioner/compare/2.1.0...2.2.0
[2.1.0]: https://github.com/tomaj/prepositioner/compare/2.0.0...2.1.0
[2.0.0]: https://github.com/tomaj/prepositioner/compare/1.1.3...2.0.0
[1.1.3]: https://github.com/tomaj/prepositioner/compare/1.1.2...1.1.3
[1.1.2]: https://github.com/tomaj/prepositioner/compare/1.1.1...1.1.2
[1.1.1]: https://github.com/tomaj/prepositioner/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/tomaj/prepositioner/compare/1.0.0...1.1.0
[1.0.0]: https://github.com/tomaj/prepositioner/releases/tag/1.0.0
