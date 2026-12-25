<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/** 400, 413, 415 or 422: something sent isn't right. `field` says what. */
final class InvalidRequestException extends ApiException
{
}
