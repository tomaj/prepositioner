<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

final readonly class Prepositioner
{
    private const array QUOTATION_MARKS = ['"', "'", "\u{201E}", "\u{201A}", "\u{201C}", "\u{2018}", '«', '‹'];

    private const string SPACE_CHARACTER = '&nbsp;';

    /**
     * Elements whose content is code or must keep its exact text; it is returned unchanged.
     */
    private const array PROTECTED_ELEMENTS = ['script', 'style', 'pre', 'code', 'kbd', 'samp', 'textarea'];

    /**
     * @param array<int, string> $prepositionsArray
     */
    public function __construct(
        private array $prepositionsArray,
        private string $escapeString = '#####',
    ) {}

    /**
     * @throws PrepositionerException when a regular expression fails (malformed UTF-8, PCRE limits)
     */
    public function formatText(string $text): string
    {
        if ($this->prepositionsArray === []) {
            return $text;
        }

        // Quote prepositions for safe regex usage
        $quotedPrepositions = array_map(
            static fn(string $preposition): string => preg_quote($preposition, '/'),
            $this->prepositionsArray,
        );
        $prepositions = implode('|', $quotedPrepositions);

        // Quote quotation marks for safe regex usage
        $quotedQuotationMarks = array_map(
            static fn(string $quotationMark): string => preg_quote($quotationMark, '/'),
            self::QUOTATION_MARKS,
        );
        $quotationMarks = implode('|', $quotedQuotationMarks);

        // Quote escape string for safe regex usage
        $quotedEscapeString = preg_quote($this->escapeString, '/');

        // Main pattern with Unicode support (/u modifier). A preposition inside a tag (the next "<" or ">" after it
        // is ">") is left alone: the first alternative skips such a run of text in one step, from its start or
        // from the ">" before it, to the ">" that closes it. It is tried only at those positions, so every run is
        // scanned at most twice and the time stays linear (a lookahead after each preposition scanned to the next
        // tag every time, which was quadratic on long text without tags). This assumes prepositions contain no "<" or
        // ">"; none of the built-in languages does.
        $insideTag = '(?:>|(?<![^<>]))[^<>]++(?=>)(*SKIP)(*FAIL)';
        $pattern = "/{$insideTag}|(\s|^|>|;|{$quotationMarks})({$prepositions})\s+/iu";
        $escapePattern = "/{$quotedEscapeString}({$prepositions}){$quotedEscapeString}/iu";

        // Even indexes are text outside the protected elements, odd indexes the protected elements
        $parts = $this->splitProtectedElements($text);
        foreach ($parts as $index => $part) {
            if ($index % 2 === 0) {
                $parts[$index] = $this->formatSegment($part, $pattern, $escapePattern);
            }
        }

        return implode('', $parts);
    }

    private function formatSegment(string $text, string $pattern, string $escapePattern): string
    {
        $replacement = '$1$2' . self::SPACE_CHARACTER;

        // Apply replacement twice to handle consecutive prepositions
        $text = $this->safePregReplace($pattern, $replacement, $text);
        $text = $this->safePregReplace($pattern, $replacement, $text);

        // Remove escape markers
        return $this->safePregReplace($escapePattern, '$1', $text);
    }

    /**
     * Splits the text on HTML comments and on the protected elements; an unclosed one (or an opening tag
     * without its ">") runs to the end. Only the starts and ends are found with regular expressions, never
     * a pattern that steps over the content, so large elements don't hit the PCRE backtrack limit and hostile
     * input stays linear. The patterns look for ASCII markup only, so they run without /u: malformed UTF-8
     * outside the protected parts is reported by the replacement afterwards, inside them it is kept as is.
     *
     * @return list<string> text outside the protected parts at even indexes, the protected parts at odd ones
     */
    private function splitProtectedElements(string $text): array
    {
        $elements = implode('|', self::PROTECTED_ELEMENTS);
        $startPattern = "/<(?:!--|({$elements})(?=[\\s>\/])[^>]*+(?:>|\\z))/i";
        $length = strlen($text);
        $parts = [];
        $offset = 0;

        while (($start = $this->safePregMatch($startPattern, $text, $offset)) !== null) {
            [$opening, $position] = $start[0];
            $contentStart = $position + strlen($opening);
            $name = $start[1][0] ?? '';
            $closePattern = $name === '' ? '/-->/' : "/<\\/{$name}\\s*>/i";
            $close = $this->safePregMatch($closePattern, $text, $contentStart);
            $end = $close === null ? $length : $close[0][1] + strlen($close[0][0]);

            $parts[] = substr($text, $offset, $position - $offset);
            $parts[] = substr($text, $position, $end - $position);
            $offset = $end;
        }
        $parts[] = substr($text, $offset);

        return $parts;
    }

    /**
     * The first match at or after $offset with byte offsets, null when there is none.
     *
     * @return array<array{string, int}>|null
     */
    private function safePregMatch(string $pattern, string $text, int $offset): ?array
    {
        $result = preg_match($pattern, $text, $match, PREG_OFFSET_CAPTURE, $offset);
        if ($result === false) {
            throw new PrepositionerException('preg_match failed: ' . $this->getPregErrorMessage(preg_last_error()));
        }

        return $result === 1 ? $match : null;
    }

    private function safePregReplace(string $pattern, string $replacement, string $subject): string
    {
        $result = preg_replace($pattern, $replacement, $subject);

        if ($result === null) {
            $error = preg_last_error();
            $errorMessage = $this->getPregErrorMessage($error);
            throw new PrepositionerException("preg_replace failed: {$errorMessage}");
        }

        return $result;
    }

    private function getPregErrorMessage(int $error): string
    {
        return match ($error) {
            PREG_NO_ERROR => 'No error',
            PREG_INTERNAL_ERROR => 'Internal PCRE error',
            PREG_BACKTRACK_LIMIT_ERROR => 'Backtrack limit exhausted',
            PREG_RECURSION_LIMIT_ERROR => 'Recursion limit exhausted',
            PREG_BAD_UTF8_ERROR => 'Malformed UTF-8 data',
            PREG_BAD_UTF8_OFFSET_ERROR => 'Bad UTF-8 offset',
            PREG_JIT_STACKLIMIT_ERROR => 'JIT stack limit exhausted',
            default => "Unknown error (code: {$error})",
        };
    }
}
