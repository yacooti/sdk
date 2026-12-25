<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewTaxpayerCreditNote from Types
 * @phpstan-import-type TaxpayerCreditNote from Types
 * @phpstan-import-type TaxpayerCreditNoteCorrection from Types
 * @phpstan-import-type TaxpayerCreditNoteFilters from Types
 */
final class TaxpayerCreditNotes
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Their credit notes, the last sent first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `sale_id`: Only this sale's.
     * - `reference`: Those with exactly this reference.
     * - `status`: Only those that stand here with KRA. One of `waiting`, `signed`, `refused`,
     *   `unconfirmed`.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerCreditNoteFilters $filters
     * @return Page<TaxpayerCreditNote>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<TaxpayerCreditNote> */
        return $this->transport->list('/taxpayer-credit-notes', $filters);
    }

    /**
     * Credit a taxpayer's signed sale.
     *
     * The key needs the permission `taxpayers:sign`. Without `lines` it cancels the sale, or what's
     * left of it. With them it's for part. KRA allows one for part of a sale, and then one for the
     * rest.
     *
     * Fields:
     *
     * - `reason` (needed): One of KRA's. One of `missing_quantity`, `missing_data`, `damaged`,
     *   `wasted`, `material_shortage`, `refund`.
     * - `reference` (needed): The taxpayer's own number for it, such as their invoice's. KRA is sent
     *   it. None of the taxpayer's other sales or credit notes can have the same.
     * - `sale_id` (needed)
     * - `keep_goods`: When cancelling, whether the customer keeps the goods, so none go back into
     *   stock. false unless it's sent.
     * - `lines`: What to credit, for part of a sale. Without it, everything that's left. Each is a
     *   `NewTaxpayerCreditNoteLine`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewTaxpayerCreditNote $fields
     * @return TaxpayerCreditNote
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerCreditNote */
        return $this->transport->post('/taxpayer-credit-notes', $fields, $idempotencyKey);
    }

    /**
     * One credit note.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return TaxpayerCreditNote
     */
    public function get(string $id): array
    {
        /** @var TaxpayerCreditNote */
        return $this->transport->get('/taxpayer-credit-notes/' . Transport::id($id));
    }

    /**
     * Send a credit note KRA refused again.
     *
     * The key needs the permission `taxpayers:sign`. It keeps its number and `reference`. Send nothing
     * to have it sent as it was. To put it right, send `reason` and what it's for, which take the
     * place of all it said.
     *
     * Fields:
     *
     * - `keep_goods`: When cancelling, whether the customer keeps the goods, so none go back into
     *   stock. false unless it's sent.
     * - `lines`: What to credit, for part of a sale. Without it, everything that's left. Each is a
     *   `NewTaxpayerCreditNoteLine`.
     * - `reason`: One of KRA's. One of `missing_quantity`, `missing_data`, `damaged`, `wasted`,
     *   `material_shortage`, `refund`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param TaxpayerCreditNoteCorrection|null $fields
     * @return TaxpayerCreditNote
     */
    public function resend(string $id, ?array $fields = null, ?string $idempotencyKey = null): array
    {
        /** @var TaxpayerCreditNote */
        return $this->transport->post('/taxpayer-credit-notes/' . Transport::id($id) . '/resend', $fields, $idempotencyKey);
    }
}
