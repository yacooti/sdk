<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type Contact from Types
 * @phpstan-import-type ContactChanges from Types
 * @phpstan-import-type ContactFilters from Types
 * @phpstan-import-type NewContact from Types
 */
final class Contacts
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Contacts, by name.
     *
     * The key needs the permission `contacts:read`.
     *
     * Filters:
     *
     * - `query`: Words in a name, KRA PIN, phone or email.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param ContactFilters $filters
     * @return Page<Contact>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<Contact> */
        return $this->transport->list('/contacts', $filters);
    }

    /**
     * Add a contact.
     *
     * The key needs the permission `contacts:write`.
     *
     * Fields:
     *
     * - `name` (needed)
     * - `address`
     * - `email`
     * - `kra_pin`: KRA is sent it, so the customer can claim the VAT.
     * - `phone`: 0712345678 will do.
     *
     * Give an `idempotencyKey` of your own, such as your order's number and what the call does, and
     * the same call sent again within 24 hours is done only once, even after your software has stopped
     * and started. Without one, only the library's own tries are safe.
     *
     * @param NewContact $fields
     * @return Contact
     */
    public function create(array $fields, ?string $idempotencyKey = null): array
    {
        /** @var Contact */
        return $this->transport->post('/contacts', $fields, $idempotencyKey);
    }

    /**
     * One contact.
     *
     * The key needs the permission `contacts:read`.
     *
     * @return Contact
     */
    public function get(string $id): array
    {
        /** @var Contact */
        return $this->transport->get('/contacts/' . Transport::id($id));
    }

    /**
     * Change a contact.
     *
     * The key needs the permission `contacts:write`. Only what's sent changes.
     *
     * Fields:
     *
     * - `address`
     * - `email`
     * - `kra_pin`: KRA is sent it, so the customer can claim the VAT.
     * - `name`
     * - `phone`: 0712345678 will do.
     *
     * @param ContactChanges $fields
     * @return Contact
     */
    public function update(string $id, array $fields): array
    {
        /** @var Contact */
        return $this->transport->patch('/contacts/' . Transport::id($id), $fields);
    }
}
