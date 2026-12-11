<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

use InvalidArgumentException;

/**
 * Thrown by Factory::build() for an unknown language or a language class that does not implement LanguageInterface.
 */
final class LanguageNotExistsException extends InvalidArgumentException implements PrepositionerExceptionInterface {}
