<?php

declare(strict_types=1);

namespace Yacooti;

/**
 * Yacooti's API, with a workspace's key:
 *
 *     $client = new Yacooti();
 *     $client->contacts->create(['name' => 'Kilele Supplies Ltd']);
 *
 * A call that gets no answer, a 5xx or a 429 is tried again, and is never done
 * twice.
 */
final class Yacooti extends Resources
{
    public const VERSION = '0.1.0';

    /**
     * @param string|null $key A workspace's key. Read from the environment variable `YACOOTI_KEY` unless it's given.
     * @param float $timeout How long each try may take, in seconds.
     * @param int $maxRetries How many more times to try after no answer, a 5xx or a 429.
     */
    public function __construct(
        #[\SensitiveParameter]
        ?string $key = null,
        string $baseUrl = 'https://yacooti.com/api/v1',
        float $timeout = 30,
        int $maxRetries = 2,
    ) {
        // What reads a .env file often fills only the first two.
        $key ??= $_SERVER['YACOOTI_KEY'] ?? $_ENV['YACOOTI_KEY'] ?? getenv('YACOOTI_KEY');
        if (!is_string($key)) {
            throw new \InvalidArgumentException('Give an API key, or set the environment variable YACOOTI_KEY');
        }
        parent::__construct(new Transport($key, $baseUrl, $timeout, $maxRetries));
    }
}
