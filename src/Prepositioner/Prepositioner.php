<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

final readonly class Prepositioner
{
    private const array QUOTATION_MARKS = ['"', "'", "\u{201E}", "\u{201A}", "\u{201C}", "\u{2018}", '«', '‹'];

    private const string SPACE_CHARACTER = '&nbsp;';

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

        // Main pattern with Unicode support (/u modifier)
        $pattern = "/(\s|^|>|;|{$quotationMarks})({$prepositions})\s+(?=[^>]*(<|$))/iu";
        $replacement = '$1$2' . self::SPACE_CHARACTER;

        // Apply replacement twice to handle consecutive prepositions
        $text = $this->safePregReplace($pattern, $replacement, $text);
        $text = $this->safePregReplace($pattern, $replacement, $text);

        // Remove escape markers
        $escapePattern = "/{$quotedEscapeString}({$prepositions}){$quotedEscapeString}/iu";

        return $this->safePregReplace($escapePattern, '$1', $text);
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
