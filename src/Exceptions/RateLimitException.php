<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/** 429: too many calls. `retryAfter` says how many seconds to wait. */
final class RateLimitException extends ApiException
{
}
