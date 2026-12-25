<?php

declare(strict_types=1);

namespace Yacooti;

use Yacooti\Exceptions\ApiException;
use Yacooti\Exceptions\NoAnswerException;

/**
 * Sends a call and reads its answer, trying again when that's safe.
 *
 * @internal
 */
final class Transport
{
    /** Longer than this, and it's for the caller to decide whether to wait. */
    private const MOST_SECONDS_TO_WAIT = 60;

    /**
     * Waits between tries. The tests put their own in its place.
     *
     * @var (\Closure(float): void)|null
     */
    public static ?\Closure $sleep = null;

    private readonly string $base;
    private readonly int $milliseconds;
    // Kept from call to call, and with it the connection.
    private readonly \CurlHandle $curl;

    public function __construct(
        #[\SensitiveParameter]
        private readonly string $key,
        string $baseUrl,
        float $timeout,
        private readonly int $maxRetries,
    ) {
        // Never with the key in the message, as it would end up in logs.
        if (preg_match('/\A[\x21-\x7e]+\z/', $key) !== 1) {
            throw new \InvalidArgumentException('The API key is empty, or has a space or a new line in it');
        }
        $private = '~\A(https://[^/\s]+|http://(localhost|127\.0\.0\.1|\[::1\])(:\d+)?)(/\S*)?\z~i';
        if (preg_match($private, $baseUrl) !== 1) {
            throw new \InvalidArgumentException(
                'baseUrl has to start with https://, or the key could be read on the way',
            );
        }
        // The most curl can count to, in milliseconds.
        if (!($timeout > 0 && $timeout < 2_147_483)) {
            throw new \InvalidArgumentException('timeout has to be a number of seconds, more than 0');
        }
        if ($maxRetries < 0) {
            throw new \InvalidArgumentException('maxRetries has to be 0 or more');
        }
        $this->base = rtrim($baseUrl, '/');
        $this->milliseconds = (int) ceil($timeout * 1000);
        $this->curl = curl_init();
    }

    /**
     * What var_dump and the like show, which is not the key.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return ['base' => $this->base];
    }

    // What the resources call.

    /**
     * @param non-empty-string $path
     * @return array<mixed>
     */
    public function get(string $path): array
    {
        return self::json($this->send('GET', $path));
    }

    /**
     * @param non-empty-string $path
     * @param array<string, mixed> $filters
     * @return Page<mixed>
     */
    public function list(string $path, array $filters): Page
    {
        foreach ($filters as $name => $value) {
            // Left out in silence, it would give everyone's instead of one's.
            if ($value === null && $name !== 'after') {
                throw new \InvalidArgumentException("$name is null. Leave it out if you don't want to filter by it");
            }
        }
        // Without the third, a php.ini could have it written with `&amp;`.
        $query = http_build_query($filters, '', '&');
        /** @var array{data: list<mixed>, next: string|null} $answer */
        $answer = $this->get($query === '' ? $path : "$path?$query");

        return new Page(
            $answer['data'],
            $answer['next'],
            fn (string $after): Page => $this->list($path, ['after' => $after] + $filters),
        );
    }

    /**
     * @param non-empty-string $path
     * @param array<string, mixed>|null $fields
     * @return array<mixed>
     */
    public function post(string $path, ?array $fields, ?string $idempotencyKey): array
    {
        $idempotencyKey ??= bin2hex(random_bytes(16));
        if (preg_match('/\A[\x21-\x7e]{1,200}\z/', $idempotencyKey) !== 1) {
            throw new \InvalidArgumentException(
                'idempotencyKey has to be 1 to 200 letters, digits and signs, without spaces',
            );
        }

        return self::json($this->send('POST', $path, $fields === null ? null : self::written($fields), $idempotencyKey));
    }

    /**
     * @param non-empty-string $path
     * @param array<string, mixed> $fields
     * @return array<mixed>
     */
    public function patch(string $path, array $fields): array
    {
        return self::json($this->send('PATCH', $path, self::written($fields)));
    }

    /** @param non-empty-string $path */
    public function delete(string $path): void
    {
        $this->send('DELETE', $path, expected: '');
    }

    /** @param non-empty-string $path */
    public function pdf(string $path): string
    {
        // KRA allows one original, and it may be the answer that was lost. The
        // caller has to know, so it isn't asked for again in silence.
        return $this->send('GET', $path, expected: 'pdf', againIfLost: false);
    }

    /** An id for an address, so that an empty one doesn't lead somewhere else. */
    public static function id(string $id): string
    {
        if (preg_match('/\A[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/i', $id) !== 1) {
            throw new \InvalidArgumentException(
                "\"$id\" isn't an id. Yacooti's look like 0d8a6c52-7a3e-4f0b-8f57-2f9b7c1d4e21",
            );
        }

        return strtolower($id);
    }

    /**
     * @param non-empty-string $method
     * @param non-empty-string $path
     */
    private function send(
        string $method,
        string $path,
        ?string $body = null,
        ?string $idempotencyKey = null,
        string $expected = 'json',
        bool $againIfLost = true,
    ): string {
        $lostBefore = false;

        for ($tries = 0; ; $tries++) {
            try {
                return $this->answer($method, $path, $body, $idempotencyKey, $expected);
            } catch (ApiException $refusal) {
                // The try before did it, and only its answer was lost.
                if ($method === 'DELETE' && $refusal->status === 404 && $lostBefore) {
                    return '';
                }
                $lost = $refusal->status >= 500 && $refusal->errorCode !== 'unavailable';
                $wait = self::waitFor($refusal, $tries);
                $problem = $refusal;
            } catch (NoAnswerException $noAnswer) {
                $lost = true;
                $wait = self::backoff($tries);
                $problem = $noAnswer;
            }

            $lostBefore = $lostBefore || $lost;
            if (($lost && !$againIfLost) || $wait === null || $tries >= $this->maxRetries) {
                throw $problem;
            }
            self::$sleep === null ? usleep((int) ($wait * 1_000_000)) : (self::$sleep)($wait);
        }
    }

    /**
     * @param non-empty-string $method
     * @param non-empty-string $path
     */
    private function answer(
        string $method,
        string $path,
        ?string $body,
        ?string $idempotencyKey,
        string $expected,
    ): string {
        // Without `Expect`, or curl may wait a second before it sends a long body.
        $headers = ["Authorization: Bearer $this->key", 'Expect:'];
        if ($idempotencyKey !== null) {
            $headers[] = "Idempotency-Key: $idempotencyKey";
        }
        // Nothing after the colon stops curl from calling an empty body a form.
        $headers[] = $body === null ? 'Content-Type:' : 'Content-Type: application/json';

        $heard = [];
        curl_reset($this->curl);
        curl_setopt_array($this->curl, [
            CURLOPT_URL => $this->base . $path,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => 'yacooti-php/' . Yacooti::VERSION . ' (PHP ' . PHP_VERSION . ')',
            CURLOPT_RETURNTRANSFER => true,
            // The API never redirects, and following one could give the key away.
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => $this->milliseconds,
            CURLOPT_NOSIGNAL => true,
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $_, string $line) use (&$heard): int {
                if (str_starts_with($line, 'HTTP/')) {
                    // A proxy's come first, and aren't ours.
                    $heard = [];
                } elseif (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $heard[strtolower($name)] = trim($value);
                }

                return strlen($line);
            },
        ]);
        if ($body !== null || $method === 'POST') {
            curl_setopt($this->curl, CURLOPT_POSTFIELDS, $body ?? '');
        }

        $came = curl_exec($this->curl);
        $status = curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE);
        /** @var array<string, string> $heard */
        if ($status >= 300) {
            // We know it's no, even if why was cut off on the way.
            throw self::refused($status, $heard, is_string($came) ? $came : '', $idempotencyKey);
        }
        if (!is_string($came)) {
            $why = curl_errno($this->curl) === CURLE_OPERATION_TIMEDOUT ? 'it took too long' : curl_error($this->curl);
            throw new NoAnswerException("No answer from Yacooti: $why", $idempotencyKey);
        }
        // Something between us, such as a hotel's log-in page, can answer too.
        $ours = $expected === '' || str_contains($heard['content-type'] ?? '', $expected);
        if (!$ours || ($expected === 'json' && !is_array(json_decode($came, true)))) {
            throw new NoAnswerException("No answer from Yacooti: what came wasn't from the API", $idempotencyKey);
        }

        return $came;
    }

    /** @param array<string, mixed> $fields */
    private static function written(array $fields): string
    {
        try {
            // An object even when it's empty, which PHP would write as a list.
            return json_encode((object) array_map(self::lists(...), $fields), JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            throw new \InvalidArgumentException("This can't be sent to Yacooti: {$error->getMessage()}", 0, $error);
        }
    }

    /**
     * Counts lists from 0 again. PHP writes one with a gap in it, such as
     * array_filter leaves, as an object.
     */
    private static function lists(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        $value = array_map(self::lists(...), $value);

        // Every name in the API is a word, so numbers are only ever a list's.
        return array_filter(array_keys($value), is_string(...)) === [] ? array_values($value) : $value;
    }

    /** @return array<mixed> */
    private static function json(string $answer): array
    {
        /** @var array<mixed> */
        return json_decode($answer, true, 512, JSON_THROW_ON_ERROR);
    }

    /** @param array<string, string> $headers */
    private static function refused(int $status, array $headers, string $body, ?string $idempotencyKey): ApiException
    {
        $answer = json_decode($body, true);
        $error = is_array($answer) && is_array($answer['error'] ?? null) ? $answer['error'] : [];
        // A proxy's, or cut off on the way, if it hasn't both of these.
        $ours = is_string($error['code'] ?? null) && is_string($error['message'] ?? null);
        $text = static fn (string $name): ?string => $ours && is_string($error[$name] ?? null) ? $error[$name] : null;
        $after = $headers['retry-after'] ?? '';

        return new (ApiException::kind($status))(
            $text('message') ?? "Yacooti's answer wasn't one of the API's",
            status: $status,
            errorCode: $text('code'),
            field: $text('field'),
            requestId: $text('request_id') ?? $headers['x-request-id'] ?? null,
            retryAfter: preg_match('/\A\d+\z/', $after) === 1 ? (int) $after : null,
            idempotencyKey: $idempotencyKey,
        );
    }

    /** Seconds until it's worth trying again, or null if it isn't. */
    private static function waitFor(ApiException $refusal, int $tries): ?float
    {
        if ($refusal->status !== 429 && $refusal->status < 500) {
            return null;
        }
        if ($refusal->retryAfter === null) {
            return self::backoff($tries);
        }

        return $refusal->retryAfter <= self::MOST_SECONDS_TO_WAIT ? $refusal->retryAfter : null;
    }

    private static function backoff(int $tries): float
    {
        // Not all at the same moment, when many calls failed together.
        return min(8, 0.5 * 2 ** $tries) * random_int(750, 1250) / 1000;
    }
}
