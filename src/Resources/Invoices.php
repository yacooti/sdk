<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type Invoice from Types
 * @phpstan-import-type InvoiceChanges from Types
 * @phpstan-import-type InvoiceFilters from Types
 * @phpstan-import-type InvoiceSummary from Types
 * @phpstan-import-type NewInvoice from Types
 */
final class Invoices
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Invoices, newest first, without their lines.
     *
     * The key needs the permission `invoices:read`.
     *
     * Filters:
     *
     * - `query`: Words in a number or a customer's name.
     * - `contact_id`: Only this contact's.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param InvoiceFilters $filters
     * @return Page<InvoiceSummary>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<InvoiceSummary> */
        return $this->transport->list('/invoices', $filters);
    }

    /**
     * Write a draft invoice.
     *
     * The key needs the permission `invoices:write`. It isn't sent to KRA until it's issued. The
     * business's company details come first.
     *
     * Fields:
     *
     * - `contact_id` (needed)
     * - `lines` (needed): Each is a `NewInvoiceLine`.
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `note`
     * - `terms_days`: Days to pay in. 30 unless it says otherwise. One of `0`, `7`, `14`, `30`, `45`,
     *   `60`, `90`.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewInvoice $fields
     * @return Invoice
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Invoice */
        return $this->transport->post('/invoices', $fields, $idempotencyKey);
    }

    /**
     * One invoice, with its lines.
     *
     * The key needs the permission `invoices:read`.
     *
     * @return Invoice
     */
    public function get(string $id): array
    {
        /** @var Invoice */
        return $this->transport->get('/invoices/' . Transport::id($id));
    }

    /**
     * Change a draft, or an invoice KRA refused.
     *
     * The key needs the permission `invoices:write`. Only what's sent changes. `lines` takes the place
     * of all it had. If it was waiting to be issued, that's called off: issue it again.
     *
     * Fields:
     *
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `contact_id`
     * - `lines`: Each is a `NewInvoiceLine`.
     * - `note`
     * - `terms_days`: Days to pay in. 30 unless it says otherwise. One of `0`, `7`, `14`, `30`, `45`,
     *   `60`, `90`.
     *
     * @param InvoiceChanges $fields
     * @return Invoice
     */
    public function update(string $id, array $fields): array
    {
        /** @var Invoice */
        return $this->transport->patch('/invoices/' . Transport::id($id), $fields);
    }

    /**
     * Delete a draft.
     *
     * The key needs the permission `invoices:write`.
     */
    public function delete(string $id): void
    {
        $this->transport->delete('/invoices/' . Transport::id($id));
    }

    /**
     * Send an invoice to KRA.
     *
     * The key needs the permission `invoices:issue`. For a draft, or an invoice KRA refused that has
     * been put right. It answers at once, and the invoice is numbered and sent in the background. Read
     * it again to follow it: `issue` goes back to null once it's numbered, or its status is failed and
     * it says why. Then `status` is waiting until KRA answers. A customer on hold or past their credit
     * limit needs a person to send it.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @return Invoice
     */
    public function issue(string $id, ?string $idempotencyKey = null): array
    {
        /** @var Invoice */
        return $this->transport->post('/invoices/' . Transport::id($id) . '/issue', null, $idempotencyKey);
    }

    /**
     * A signed invoice's PDF.
     *
     * The key needs the permission `invoices:read`. KRA allows one original. The first PDF anyone
     * takes is it, so give that one to the customer: any after it is marked as a copy. Up to 60 in 10
     * minutes for each key.
     *
     * If the answer is lost on the way, it isn't asked for again and a `NoAnswerException` is thrown,
     * as the one that was lost may have been the original.
     *
     * @return string The PDF's bytes.
     */
    public function pdf(string $id): string
    {
        return $this->transport->pdf('/invoices/' . Transport::id($id) . '/pdf');
    }
}
