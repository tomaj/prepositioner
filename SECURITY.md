# Security Policy

## Supported Versions

Security fixes are provided for the lines below.

| Version | Supported |
| ------- | --------- |
| 5.x     | Yes, once 5.0.0 is released: bug fixes and security fixes |
| 4.x     | Bug fixes and security fixes until 5.0.0 is released, then security fixes only for six months |
| < 4.0   | No |

4.x is the current stable line. When 5.0.0 is released, 4.x gets fixes for security vulnerabilities only, for six months after the 5.0.0 release; there is no 4.x maintenance branch, so a fix is released from one created from the `4.0.0` tag. Versions older than 4.0 do not receive security updates.

## Reporting a Vulnerability

Do not open a public GitHub issue for a security vulnerability.

The preferred way to report a vulnerability is [GitHub private vulnerability reporting](https://github.com/tomaj/prepositioner/security/advisories/new).

If you cannot use private vulnerability reporting, email the details to **tomasmajer@gmail.com**.

Please include:

- A description of the vulnerability
- Steps to reproduce, or a proof of concept (the input text and the language)
- The prepositioner and PHP versions
- The potential impact
- A suggested fix, if you have one

### Response

You will receive an acknowledgement within 14 days.

### Coordinated disclosure

We follow coordinated disclosure. Please give us time to prepare a fix before discussing the issue in public.

When a fix is ready, we publish a [GitHub Security Advisory](https://github.com/tomaj/prepositioner/security/advisories) and record the security fix in the [CHANGELOG](https://github.com/tomaj/prepositioner/blob/master/CHANGELOG.md).

## Security considerations

prepositioner has no runtime dependencies. It rewrites text with regular expressions, usually HTML that is then printed without escaping (`{$text|prepositions|noescape}`):

- **Not a sanitizer.** `formatText()` keeps the markup it gets, including `<script>` and event handler attributes. Run untrusted HTML through an HTML sanitizer first; formatting does not make it safe, and printing the result unescaped is only as safe as the input.
- **Large input (processing time, PCRE limits).** Processing time grows with the input size, and very large inputs can hit `pcre.backtrack_limit` or the JIT stack limit. `formatText()` then throws `PrepositionerException` instead of returning partial text. Limit the size of untrusted input, and catch the exception and fall back to the original text.
- **HTML-preserving regex.** Tags and attributes are recognised by a lookahead, not an HTML parser. Malformed markup (a stray `>` in text, unquoted attributes containing `>`) can make a replacement land in an attribute value. The content of `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` and HTML comments is never changed.
- **Escape string.** The `$escapeString` (default `#####`) is regex-quoted, but text that contains it around a preposition loses the markers. Do not let untrusted users choose the escape string.
