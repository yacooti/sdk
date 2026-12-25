<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/** What came to your webhook's address isn't from Yacooti, or is old. */
final class SignatureException extends YacootiException
{
}
