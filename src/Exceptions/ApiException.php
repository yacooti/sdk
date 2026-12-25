<?php

declare(strict_types=1);

namespace Yacooti\Exceptions;

/**
 * Yacooti answered, and it was no.
 *
 * Go by `errorCode`, which doesn't change: each is explained at
 * https://yacooti.com/developers/errors. It's null if the answer wasn't from
 * the API itself, such as a proxy's.
 */
class ApiException extends YacootiException
{
    /**
     * @internal
     * @param string|null $errorCode The documentation's `code`. PHP keeps that name for itself.
     * @param string|null $field What it's about, such as `lines[0].quantity`, if it's one thing.
     * @param string|null $requestId Name this when you ask us for help.
     * @param int|null $retryAfter How many seconds to wait before trying again, if we said.
     * @param string|null $idempotencyKey The one the call was sent with, if it had one.
     */
    final public function __construct(
        string $message,
        public readonly int $status,
        public readonly ?string $errorCode = null,
        public readonly ?string $field = null,
        public readonly ?string $requestId = null,
        public readonly ?int $retryAfter = null,
        public readonly ?string $idempotencyKey = null,
    ) {
        parent::__construct($message, $status);
    }

    /**
     * The kind of refusal a status is.
     *
     * @internal
     * @return class-string<ApiException>
     */
    public static function kind(int $status): string
    {
        return match (true) {
            $status >= 500 => ServerException::class,
            in_array($status, [400, 413, 415, 422], true) => InvalidRequestException::class,
            $status === 401 => AuthenticationException::class,
            $status === 403 => PermissionDeniedException::class,
            $status === 404 => NotFoundException::class,
            $status === 409 => ConflictException::class,
            $status === 429 => RateLimitException::class,
            default => self::class,
        };
    }
}
