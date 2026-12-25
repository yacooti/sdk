<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewTaxpayerSale from Types
 * @phpstan-import-type TaxpayerSale from Types
 * @phpstan-import-type TaxpayerSaleCorrection from Types
 * @phpstan-import-type TaxpayerSaleFilters from Types
 */
final class TaxpayerSales
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Taxpayers' sales, the last sent first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `reference`: Those with exactly this reference.
     * - `status`: Only those that stand here with KRA. One of `waiting`, `signed`, `refused`,
     *   `unconfirmed`.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerSaleFilters $filters
     * @return Page<TaxpayerSale>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<TaxpayerSale> */
        return $this->transport->list('/taxpayer-sales', $filters);
    }

    /**
     * Send a taxpayer's sale to be signed.
     *
     * The key needs the permission `taxpayers:sign`. It answers at once, with `kra.status` waiting,
     * and the sale can't be called back. KRA's signature comes by webhook, or when you read the sale
     * again. `reference` is unique for the taxpayer for good, credit notes' too: the same sale sent
     * again with it is never signed twice.
     *
     * Fields:
     *
     * - `lines` (needed): Each is a `NewTaxpayerSaleLine`.
     * - `payment_method` (needed): One of `cash`, `credit`, `cash_and_credit`, `cheque`, `card`,
     *   `mobile_money`, `other`.
     * - `reference` (needed): The taxpayer's own number for it, such as their invoice's. KRA is sent
     *   it. None of the taxpayer's other sales or credit notes can have the same.
     * - `taxpayer_id` (needed)
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `customer_kra_pin`: With it, the customer can claim the VAT.
     * - `customer_name`
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewTaxpayerSale $fields
     * @return TaxpayerSale
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerSale */
        return $this->transport->post('/taxpayer-sales', $fields, $idempotencyKey);
    }

    /**
     * One sale.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return TaxpayerSale
     */
    public function get(string $id): array
    {
        /** @var TaxpayerSale */
        return $this->transport->get('/taxpayer-sales/' . Transport::id($id));
    }

    /**
     * Send a sale KRA refused again.
     *
     * The key needs the permission `taxpayers:sign`. It keeps its number and `reference`, so the
     * branch's numbers stay unbroken. Send nothing to have it sent as it was. To put it right, send
     * `payment_method`, `lines` and the customer's details: they take the place of all it said.
     *
     * Fields:
     *
     * - `customer_kra_pin`: With it, the customer can claim the VAT.
     * - `customer_name`
     * - `lines`: Each is a `NewTaxpayerSaleLine`.
     * - `payment_method`: One of `cash`, `credit`, `cash_and_credit`, `cheque`, `card`,
     *   `mobile_money`, `other`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param TaxpayerSaleCorrection|null $fields
     * @return TaxpayerSale
     */
    public function resend(string $id, ?array $fields = null, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerSale */
        return $this->transport->post('/taxpayer-sales/' . Transport::id($id) . '/resend', $fields, $idempotencyKey);
    }
}
