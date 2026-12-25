<?php

declare(strict_types=1);

namespace Yacooti;

use Yacooti\Exceptions\SignatureException;

/** @phpstan-import-type WebhookEvent from Types */
final class Webhook
{
    /**
     * Checks that what came to your webhook's address is from Yacooti, and reads it.
     *
     * The same event can come twice, so keep each `id` and skip one you've had.
     *
     * @param string $body The request's body exactly as it came, not JSON that was read and written again.
     * @param string|null $signature Its `Yacooti-Signature` header.
     * @param string $secret The one you were shown when you added the webhook.
     * @param int $tolerance How old it may be, in seconds.
     * @return WebhookEvent
     * @throws SignatureException if it isn't from us: answer that with a 400.
     */
    public static function read(
        string $body,
        ?string $signature,
        #[\SensitiveParameter]
        string $secret,
        int $tolerance = 300,
    ): array {
        if ($secret === '') {
            throw new \InvalidArgumentException("The webhook's secret is empty");
        }

        $sent = '';
        $signatures = [];
        foreach (explode(',', $signature ?? '') as $part) {
            [$name, $value] = explode('=', trim($part), 2) + [1 => ''];
            if ($name === 't') {
                $sent = $value;
            } elseif ($name === 'v1') {
                $signatures[] = $value;
            }
        }

        $expected = hash_hmac('sha256', "$sent.$body", $secret);
        // There are two for a day after the secret is replaced.
        $matches = array_filter($signatures, static fn (string $given): bool => hash_equals($expected, $given));
        if ($matches === []) {
            throw new SignatureException("The signature doesn't match");
        }
        // Ours, so it's a number.
        if (abs(time() - (int) $sent) > $tolerance) {
            throw new SignatureException('It was sent too long ago');
        }

        /** @var WebhookEvent $event */
        $event = json_decode($body, true, 512, JSON_THROW_ON_ERROR);

        return $event;
    }
}
