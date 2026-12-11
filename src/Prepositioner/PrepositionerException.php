<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

use RuntimeException;

/**
 * Thrown by Prepositioner::formatText() when a regular expression fails (malformed UTF-8, PCRE limits).
 */
final class PrepositionerException extends RuntimeException implements PrepositionerExceptionInterface {}
