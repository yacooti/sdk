<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type Item from Types
 * @phpstan-import-type ItemChanges from Types
 * @phpstan-import-type ItemFilters from Types
 * @phpstan-import-type NewItem from Types
 */
final class Items
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Items, by name.
     *
     * The key needs the permission `items:read`.
     *
     * Filters:
     *
     * - `query`: Words in a name.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param ItemFilters $filters
     * @return Page<Item>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<Item> */
        return $this->transport->list('/items', $filters);
    }

    /**
     * Add an item.
     *
     * The key needs the permission `items:write`.
     *
     * Fields:
     *
     * - `name` (needed)
     * - `tax_type` (needed): KRA's letter: A exempt, B 16%, C zero-rated, D not a VAT sale, E 8%. One
     *   of `A`, `B`, `C`, `D`, `E`.
     * - `unit_price` (needed)
     * - `class_code`: KRA's classification. An invoice can't be issued with an item without one.
     * - `quantity_unit`: KRA's code for how it's counted. U, each, unless it says otherwise. One of
     *   `U`, `KG`, `GRM`, `LTR`, `MTR`, `M2`, `M3`, `BX`, `PA`, `BG`, `BE`, `DZ`, `PR`, `SET`, `RO`,
     *   `ST`, `TNE`.
     * - `type`: service unless it says otherwise. One of `service`, `goods`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewItem $fields
     * @return Item
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Item */
        return $this->transport->post('/items', $fields, $idempotencyKey);
    }

    /**
     * One item.
     *
     * The key needs the permission `items:read`.
     *
     * @return Item
     */
    public function get(string $id): array
    {
        /** @var Item */
        return $this->transport->get('/items/' . Transport::id($id));
    }

    /**
     * Change an item.
     *
     * The key needs the permission `items:write`. Only what's sent changes.
     *
     * Fields:
     *
     * - `class_code`: KRA's classification. An invoice can't be issued with an item without one.
     * - `name`
     * - `quantity_unit`: KRA's code for how it's counted. U, each, unless it says otherwise. One of
     *   `U`, `KG`, `GRM`, `LTR`, `MTR`, `M2`, `M3`, `BX`, `PA`, `BG`, `BE`, `DZ`, `PR`, `SET`, `RO`,
     *   `ST`, `TNE`.
     * - `tax_type`: KRA's letter: A exempt, B 16%, C zero-rated, D not a VAT sale, E 8%. One of `A`,
     *   `B`, `C`, `D`, `E`.
     * - `type`: service unless it says otherwise. One of `service`, `goods`.
     * - `unit_price`
     *
     * @param ItemChanges $fields
     * @return Item
     */
    public function update(string $id, array $fields): array
    {
        /** @var Item */
        return $this->transport->patch('/items/' . Transport::id($id), $fields);
    }
}
