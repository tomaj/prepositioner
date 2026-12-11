# FAQ

## Why `&nbsp;` and not the U+00A0 character?

`formatText()` is meant for HTML, where the entity is visible in the source, survives editors that normalise whitespace and does not depend on the output encoding. If you need the character (plain text, e-mail subjects, PDFs), convert the result:

```php
$result = str_replace('&nbsp;', "\u{00A0}", $prepositioner->formatText('Ideme v sobotu.'));

echo bin2hex($result);
```

<!-- snippet: output -->

```text
4964656d652076c2a0736f626f74752e
```

## Is the output safe to print without escaping?

Only if the input was. `formatText()` keeps the markup it gets, so it is not a sanitizer. Escape plain text first (`htmlspecialchars()`), and run user HTML through an HTML sanitizer before formatting. The [Latte](./examples/latte) and [Twig](./examples/twig) examples show filters for both cases.

## Are HTML attributes and code changed?

No. A preposition is only replaced when the next `>` comes after a `<`, so attribute values (`<a href="/v/k">`) stay as they are, and the content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and HTML comments is skipped (see [How it works](./guide/how-it-works#code-and-preformatted-elements)).

```php
echo $prepositioner->formatText('<a title="a v k" href="/v/k">v meste</a> <code>a = v</code>');
```

<!-- snippet: output -->

```text
<a title="a v k" href="/v/k">v&nbsp;meste</a> <code>a = v</code>
```

## Can I run it twice on the same text?

Yes. The result of a second run is the same, because a preposition already followed by `&nbsp;` is not followed by whitespace any more.

```php
$once = $prepositioner->formatText('a v dome');

echo $prepositioner->formatText($once) === $once ? 'same' : 'different';
```

<!-- snippet: output -->

```text
same
```

## How do I keep one preposition unchanged?

Wrap it in the escape string (`#####` by default, or the second argument of the constructor and `Factory::build()`): `#####a#####` is printed as `a` with a normal space after it.

## How fast is it?

It runs a few regular expressions over the text, so the time grows with its length; an article takes milliseconds. Create the `Prepositioner` once and reuse it, and limit the size of untrusted input. Very large inputs can hit the PCRE limits (`pcre.backtrack_limit`); `formatText()` then throws `PrepositionerException`, see [Error handling](./examples/error-handling).

## My language is missing

Pass your own list to `new Prepositioner([...])` or implement `LanguageInterface` ([example](./examples/custom-language)). To add it to the package, follow [Adding a language](./guide/adding-language).
