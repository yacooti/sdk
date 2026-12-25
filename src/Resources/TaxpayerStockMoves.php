<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewTaxpayerStockMove from Types
 * @phpstan-import-type TaxpayerStockMove from Types
 * @phpstan-import-type TaxpayerStockMoveFilters from Types
 */
final class TaxpayerStockMoves
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * What came to taxpayers' branches and left them, the last first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerStockMoveFilters $filters
     * @return Page<TaxpayerStockMove>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<TaxpayerStockMove> */
        return $this->transport->list('/taxpayer-stock-moves', $filters);
    }

    /**
     * Record goods that came or went.
     *
     * The key needs the permission `taxpayers:write`. For goods bought, counted or thrown away. Sales
     * take theirs out of stock by themselves, and credit notes put back what was returned. KRA doesn't
     * allow more to be sold than there is.
     *
     * Fields:
     *
     * - `item_reference` (needed): One of the branch's registered goods.
     * - `quantity` (needed): Under a million, with up to two decimals, such as "1.5".
     * - `taxpayer_id` (needed)
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `kind`: bought unless it says otherwise. counted_more and counted_less are for a count that
     *   didn't match. One of `bought`, `counted_more`, `counted_less`, `discarded`.
     * - `note`
     * - `unit_cost`: What one cost, in cents with VAT. Needed when they were bought.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewTaxpayerStockMove $fields
     * @return TaxpayerStockMove
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerStockMove */
        return $this->transport->post('/taxpayer-stock-moves', $fields, $idempotencyKey);
    }

    /**
     * One movement.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return TaxpayerStockMove
     */
    public function get(string $id): array
    {
        /** @var TaxpayerStockMove */
        return $this->transport->get('/taxpayer-stock-moves/' . Transport::id($id));
    }

    /**
     * Send a movement KRA refused again.
     *
     * The key needs the permission `taxpayers:write`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @return TaxpayerStockMove
     */
    public function resend(string $id, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerStockMove */
        return $this->transport->post('/taxpayer-stock-moves/' . Transport::id($id) . '/resend', null, $idempotencyKey);
    }
}
