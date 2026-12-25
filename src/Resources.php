<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti;

/** Each group of the API's calls. */
abstract class Resources
{
    public readonly Resources\Classes $classes;
    public readonly Resources\Contacts $contacts;
    public readonly Resources\Devices $devices;
    public readonly Resources\Invoices $invoices;
    public readonly Resources\Items $items;
    public readonly Resources\Payments $payments;
    public readonly Resources\TaxpayerCreditNotes $taxpayerCreditNotes;
    public readonly Resources\TaxpayerDayReports $taxpayerDayReports;
    public readonly Resources\TaxpayerItems $taxpayerItems;
    public readonly Resources\TaxpayerSales $taxpayerSales;
    public readonly Resources\TaxpayerStockMoves $taxpayerStockMoves;
    public readonly Resources\Taxpayers $taxpayers;

    /** @internal */
    public function __construct(Transport $transport)
    {
        $this->classes = new Resources\Classes($transport);
        $this->contacts = new Resources\Contacts($transport);
        $this->devices = new Resources\Devices($transport);
        $this->invoices = new Resources\Invoices($transport);
        $this->items = new Resources\Items($transport);
        $this->payments = new Resources\Payments($transport);
        $this->taxpayerCreditNotes = new Resources\TaxpayerCreditNotes($transport);
        $this->taxpayerDayReports = new Resources\TaxpayerDayReports($transport);
        $this->taxpayerItems = new Resources\TaxpayerItems($transport);
        $this->taxpayerSales = new Resources\TaxpayerSales($transport);
        $this->taxpayerStockMoves = new Resources\TaxpayerStockMoves($transport);
        $this->taxpayers = new Resources\Taxpayers($transport);
    }
}
