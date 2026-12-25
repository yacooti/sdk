<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewTaxpayer from Types
 * @phpstan-import-type Taxpayer from Types
 * @phpstan-import-type TaxpayerChanges from Types
 * @phpstan-import-type TaxpayerFilters from Types
 */
final class Taxpayers
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Taxpayers, by name.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `query`: Words in a name, KRA PIN or reference.
     * - `reference`: The one with exactly this reference.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerFilters $filters
     * @return Page<Taxpayer>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<Taxpayer> */
        return $this->transport->list('/taxpayers', $filters);
    }

    /**
     * Add a taxpayer.
     *
     * The key needs the permission `taxpayers:write`. A test key adds it on KRA's test system, and a
     * live key on the live one.
     *
     * Fields:
     *
     * - `kra_pin` (needed): Such as P051234567X. No two of your taxpayers can have the same.
     * - `name` (needed)
     * - `reference`: Your own id for it, if you like. No two can have the same.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewTaxpayer $fields
     * @return Taxpayer
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Taxpayer */
        return $this->transport->post('/taxpayers', $fields, $idempotencyKey);
    }

    /**
     * One taxpayer.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return Taxpayer
     */
    public function get(string $id): array
    {
        /** @var Taxpayer */
        return $this->transport->get('/taxpayers/' . Transport::id($id));
    }

    /**
     * Change a taxpayer.
     *
     * The key needs the permission `taxpayers:write`. Only what's sent changes. Its KRA PIN can't
     * change once it has a device.
     *
     * Fields:
     *
     * - `kra_pin`: Such as P051234567X. No two of your taxpayers can have the same.
     * - `name`
     * - `reference`: Your own id for it, if you like. No two can have the same.
     *
     * @param TaxpayerChanges $fields
     * @return Taxpayer
     */
    public function update(string $id, array $fields): array
    {
        /** @var Taxpayer */
        return $this->transport->patch('/taxpayers/' . Transport::id($id), $fields);
    }
}
