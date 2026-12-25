<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/**
 * Yacooti couldn't be reached, or its answer was lost on the way.
 *
 * What you asked for may have been done. To find out without doing it twice,
 * send the same call again with the same `idempotencyKey`: this one's is here,
 * also when the library made it up. It's null for calls that don't have one.
 */
final class NoAnswerException extends YacootiException
{
    /** @internal */
    public function __construct(string $message, public readonly ?string $idempotencyKey = null)
    {
        parent::__construct($message);
    }
}
