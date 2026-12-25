<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type NewPayment from Types
 * @phpstan-import-type Payment from Types
 * @phpstan-import-type PaymentFilters from Types
 */
final class Payments
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Payments and refunds, the last recorded first. One taken off again is left out.
     *
     * The key needs the permission `payments:read`.
     *
     * Filters:
     *
     * - `invoice_id`: Only this invoice's.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param PaymentFilters $filters
     * @return Page<Payment>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<Payment> */
        return $this->transport->list('/payments', $filters);
    }

    /**
     * Record a payment.
     *
     * The key needs the permission `payments:write`. It's written down as if typed in on the invoice's
     * page. No money is moved. The invoice has to be signed, and the amount no more than is owed.
     *
     * Fields:
     *
     * - `amount` (needed): In cents, and no more than is owed.
     * - `invoice_id` (needed)
     * - `method` (needed): One of `mpesa`, `bank`, `cash`, `cheque`, `card`.
     * - `kind`: payment unless it says otherwise. A refund is what was given back when the invoice's
     *   `owed` is below zero. One of `payment`, `refund`.
     * - `paid_on`: Today unless it's sent.
     * - `reference`
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewPayment $fields
     * @return Payment
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Payment */
        return $this->transport->post('/payments', $fields, $idempotencyKey);
    }
}
