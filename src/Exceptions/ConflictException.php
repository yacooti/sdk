<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/** 409: it can't be done as things stand. `errorCode` says why. */
final class ConflictException extends ApiException
{
}
