<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewTaxpayerItem from Types
 * @phpstan-import-type TaxpayerItem from Types
 * @phpstan-import-type TaxpayerItemChanges from Types
 * @phpstan-import-type TaxpayerItemFilters from Types
 */
final class TaxpayerItems
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Taxpayers' items, the last added first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `branch`: Only this branch's, such as 00.
     * - `reference`: Those with exactly this reference.
     * - `status`: Only those that stand here. One of `waiting`, `registered`, `failed`.
     * - `query`: Words in a name.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerItemFilters $filters
     * @return Page<TaxpayerItem>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<TaxpayerItem> */
        return $this->transport->list('/taxpayer-items', $filters);
    }

    /**
     * Register a taxpayer's item.
     *
     * The key needs the permission `taxpayers:write`. It answers at once, and KRA is asked in the
     * background. It can be sold once `status` is registered. If KRA doesn't take it, `status` is
     * failed and `problem` says why: change it to try again.
     *
     * Fields:
     *
     * - `class_code` (needed): KRA's classification, from `/classes`.
     * - `name` (needed)
     * - `reference` (needed): Your own id for it, which sales name it by. It can't change.
     * - `tax_type` (needed): KRA's letter: A exempt, B 16%, C zero-rated, D not a VAT sale, E 8%. One
     *   of `A`, `B`, `C`, `D`, `E`.
     * - `taxpayer_id` (needed)
     * - `type` (needed): Goods and raw materials have stock. One of `service`, `goods`,
     *   `raw_material`.
     * - `unit_price` (needed): In cents, with VAT.
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `origin`: The country it's from, in two letters. KE unless it's sent.
     * - `package_unit`: KRA's code for how it's packed. NT, none, unless it's sent.
     * - `quantity_unit`: KRA's code for how it's counted, such as KG. U, each, unless it's sent.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewTaxpayerItem $fields
     * @return TaxpayerItem
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerItem */
        return $this->transport->post('/taxpayer-items', $fields, $idempotencyKey);
    }

    /**
     * One item.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return TaxpayerItem
     */
    public function get(string $id): array
    {
        /** @var TaxpayerItem */
        return $this->transport->get('/taxpayer-items/' . Transport::id($id));
    }

    /**
     * Change a taxpayer's item.
     *
     * The key needs the permission `taxpayers:write`. Only what's sent changes. KRA is told in the
     * background, and the item can't be sold until it has taken the change. One that's registered and
     * stays the same isn't sent again. Once it has had stock, its type, origin and units can't change.
     *
     * Fields:
     *
     * - `class_code`: KRA's classification, from `/classes`.
     * - `name`
     * - `origin`: The country it's from, in two letters. KE unless it's sent.
     * - `package_unit`: KRA's code for how it's packed. NT, none, unless it's sent.
     * - `quantity_unit`: KRA's code for how it's counted, such as KG. U, each, unless it's sent.
     * - `tax_type`: KRA's letter: A exempt, B 16%, C zero-rated, D not a VAT sale, E 8%. One of `A`,
     *   `B`, `C`, `D`, `E`.
     * - `type`: Goods and raw materials have stock. One of `service`, `goods`, `raw_material`.
     * - `unit_price`: In cents, with VAT.
     *
     * @param TaxpayerItemChanges $fields
     * @return TaxpayerItem
     */
    public function update(string $id, array $fields): array
    {
        /** @var TaxpayerItem */
        return $this->transport->patch('/taxpayer-items/' . Transport::id($id), $fields);
    }
}
