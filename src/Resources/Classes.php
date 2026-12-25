<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type Class from Types
 * @phpstan-import-type ClassFilters from Types
 */
final class Classes
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Search KRA's classes, for an item's `class_code`.
     *
     * The key needs the permission `taxpayers:read`. KRA gives its list only to a device, so there's
     * nothing to search until one of your taxpayers has one.
     *
     * Filters:
     *
     * - `query` (needed): Words from its name, or the start of its code.
     *
     * @param ClassFilters $filters
     * @return Page<Class>
     */
    public function search(array $filters): Page
    {
        /** @var Page<Class> */
        return $this->transport->list('/classes', $filters);
    }
}
