<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti\Resources;

use Yacooti\Page;
use Yacooti\Transport;
use Yacooti\Types;

/**
 * @phpstan-import-type TaxpayerDayReport from Types
 * @phpstan-import-type TaxpayerDayReportFilters from Types
 */
final class TaxpayerDayReports
{
    /** @internal */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * The daily reports (Z reports) of taxpayers' branches, the last made first.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * Filters:
     *
     * - `taxpayer_id`: Only this taxpayer's.
     * - `limit`: How many at most.
     * - `after`: The `next` of the page before.
     *
     * @param TaxpayerDayReportFilters $filters
     * @return Page<TaxpayerDayReport>
     */
    public function list(array $filters = []): Page
    {
        /** @var Page<TaxpayerDayReport> */
        return $this->transport->list('/taxpayer-day-reports', $filters);
    }

    /**
     * One daily report.
     *
     * The key needs the permission `taxpayers:read`.
     *
     * @return TaxpayerDayReport
     */
    public function get(string $id): array
    {
        /** @var TaxpayerDayReport */
        return $this->transport->get('/taxpayer-day-reports/' . Transport::id($id));
    }
}
