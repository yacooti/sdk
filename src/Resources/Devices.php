<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type Device from Types
 * @phpstan-import-type DeviceFilters from Types
 * @phpstan-import-type NewDevice from Types
 */
final class Devices
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Taxpayers' devices, the last asked for first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param DeviceFilters $filters
     * @return Page<Device>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<Device> */
        return $this->transport->list('/devices', $filters);
    }

    /**
     * Set up a taxpayer's device.
     *
     * The key needs the permission `taxpayers:write`. For a device KRA has already approved for the
     * taxpayer's branch. It answers at once, and KRA is asked in the background. Read it again to
     * follow it: `status` becomes active, or failed and `problem` says why. Once it's active it takes
     * the place of the branch's device before it, and carries on its invoice numbers.
     *
     * Fields:
     *
     * - `serial` (needed): The device's serial number, as KRA approved it.
     * - `taxpayer_id` (needed)
     * - `branch`: KRA's number for the branch, such as 01. The head office, 00, if not sent.
     * - `next_invoice_number`: If the branch has sent KRA invoices from another system, the number
     *   after its last. 1 unless it's sent.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewDevice $fields
     * @return Device
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Device */
        return $this->transport->post('/devices', $fields, $idempotencyKey);
    }

    /**
     * One device.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return Device
     */
    public function get(string $id): array
    {
        /** @var Device */
        return $this->transport->get('/devices/' . Transport::id($id));
    }
}
