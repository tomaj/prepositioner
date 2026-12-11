<?php

declare(strict_types=1);

namespace Tomaj\Prepositioner;

/**
 * Implemented by every exception the package throws, so callers can catch all of them with one type.
 */
interface PrepositionerExceptionInterface extends \Throwable {}
