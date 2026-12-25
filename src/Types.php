<?php

// Made from the API's OpenAPI document by scripts/generate.php. Don't edit it by hand.

declare(strict_types=1);

namespace Yacooti;

/**
 * What's sent to the API and what it answers, named as the documentation names it.
 *
 * They're plain arrays when it runs. These are for PHPStan, and a class of yours can use one with
 * `@phpstan-import-type Invoice from \Yacooti\Types`.
 *
 * @phpstan-type NewContact array{
 *   address?: string|null,
 *   email?: string|null,
 *   kra_pin?: string|null,
 *   name: string,
 *   phone?: string|null,
 * }
 * @phpstan-type NewDevice array{
 *   branch?: string,
 *   next_invoice_number?: int,
 *   serial: string,
 *   taxpayer_id: string,
 * }
 * @phpstan-type NewInvoiceLine array{
 *   item_id: string,
 *   quantity: string|int|float,
 *   unit_price?: int,
 * }
 * @phpstan-type NewInvoice array{
 *   branch?: string|null,
 *   contact_id: string,
 *   lines: list<NewInvoiceLine>,
 *   note?: string|null,
 *   terms_days?: 0|7|14|30|45|60|90,
 * }
 * @phpstan-type NewItem array{
 *   class_code?: string|null,
 *   name: string,
 *   quantity_unit?: 'U'|'KG'|'GRM'|'LTR'|'MTR'|'M2'|'M3'|'BX'|'PA'|'BG'|'BE'|'DZ'|'PR'|'SET'|'RO'|'ST'|'TNE',
 *   tax_type: 'A'|'B'|'C'|'D'|'E',
 *   type?: 'service'|'goods',
 *   unit_price: int,
 * }
 * @phpstan-type NewPayment array{
 *   amount: int,
 *   invoice_id: string,
 *   kind?: 'payment'|'refund',
 *   method: 'mpesa'|'bank'|'cash'|'cheque'|'card',
 *   paid_on?: string,
 *   reference?: string|null,
 * }
 * @phpstan-type NewTaxpayer array{
 *   kra_pin: string,
 *   name: string,
 *   reference?: string|null,
 * }
 * @phpstan-type NewTaxpayerCreditNoteLine array{
 *   amount_off?: int,
 *   line: int,
 *   quantity?: string|int|float,
 * }
 * @phpstan-type NewTaxpayerCreditNote array{
 *   keep_goods?: bool,
 *   lines?: list<NewTaxpayerCreditNoteLine>,
 *   reason: 'missing_quantity'|'missing_data'|'damaged'|'wasted'|'material_shortage'|'refund',
 *   reference: string,
 *   sale_id: string,
 * }
 * @phpstan-type NewTaxpayerItem array{
 *   branch?: string,
 *   class_code: string,
 *   name: string,
 *   origin?: string,
 *   package_unit?: string,
 *   quantity_unit?: string,
 *   reference: string,
 *   tax_type: 'A'|'B'|'C'|'D'|'E',
 *   taxpayer_id: string,
 *   type: 'service'|'goods'|'raw_material',
 *   unit_price: int,
 * }
 * @phpstan-type NewTaxpayerSaleLine array{
 *   discount?: int,
 *   item_reference: string,
 *   quantity: string|int|float,
 *   unit_price: int,
 * }
 * @phpstan-type NewTaxpayerSale array{
 *   branch?: string,
 *   customer_kra_pin?: string|null,
 *   customer_name?: string|null,
 *   lines: list<NewTaxpayerSaleLine>,
 *   payment_method: 'cash'|'credit'|'cash_and_credit'|'cheque'|'card'|'mobile_money'|'other',
 *   reference: string,
 *   taxpayer_id: string,
 * }
 * @phpstan-type NewTaxpayerStockMove array{
 *   branch?: string,
 *   item_reference: string,
 *   kind?: 'bought'|'counted_more'|'counted_less'|'discarded',
 *   note?: string|null,
 *   quantity: string|int|float,
 *   taxpayer_id: string,
 *   unit_cost?: int,
 * }
 * @phpstan-type Class array{
 *   code: string,
 *   name: string,
 *   tax_type: 'A'|'B'|'C'|'D'|'E'|null,
 * }
 * @phpstan-type Contact array{
 *   address: string|null,
 *   created_at: string,
 *   credit_limit: int|null,
 *   email: string|null,
 *   id: string,
 *   kra_pin: string|null,
 *   name: string,
 *   on_hold: bool,
 *   phone: string|null,
 *   updated_at: string,
 * }
 * @phpstan-type ContactChanges array{
 *   address?: string|null,
 *   email?: string|null,
 *   kra_pin?: string|null,
 *   name?: string,
 *   phone?: string|null,
 * }
 * @phpstan-type CreditNote array{
 *   kra: KRA,
 *   number: string|null,
 *   total: int,
 * }
 * @phpstan-type DaySummaryByPaymentMethod array{
 *   card: int,
 *   cash: int,
 *   cash_and_credit: int,
 *   cheque: int,
 *   credit: int,
 *   mobile_money: int,
 *   other: int,
 * }
 * @phpstan-type DaySum array{
 *   tax: int,
 *   total: int,
 * }
 * @phpstan-type DaySummaryByTaxType array{
 *   A: DaySum,
 *   B: DaySum,
 *   C: DaySum,
 *   D: DaySum,
 *   E: DaySum,
 * }
 * @phpstan-type DaySummary array{
 *   by_payment_method: DaySummaryByPaymentMethod,
 *   by_tax_type: DaySummaryByTaxType,
 *   count: int,
 *   tax: int,
 *   total: int,
 * }
 * @phpstan-type DeviceProblem array{
 *   code: 'in_use'|'documents_waiting'|'key_removed'|'key_ended'|'wrong_environment'|'module_off'|'kra_refused'|'kra_unreachable'|'failed',
 *   message: string,
 * }
 * @phpstan-type Device array{
 *   branch: string,
 *   control_unit_id: string|null,
 *   created_at: string,
 *   id: string,
 *   kra_branch_name: string|null,
 *   kra_name: string|null,
 *   next_invoice_number: int,
 *   problem: DeviceProblem|null,
 *   serial: string,
 *   status: 'waiting'|'active'|'failed'|'replaced',
 *   taxpayer_id: string,
 *   test: bool,
 *   updated_at: string,
 * }
 * @phpstan-type InvoiceEventData array{
 *   credit_note: CreditNote|null,
 *   invoice: InvoiceSummary,
 * }
 * @phpstan-type Event array{
 *   created_at: string,
 *   data: InvoiceEventData,
 *   id: string,
 *   type: 'invoice.issue_failed'|'invoice.signed'|'invoice.refused'|'invoice.unconfirmed'|'invoice.paid'|'credit_note.signed'|'credit_note.refused'|'credit_note.unconfirmed',
 * }
 * @phpstan-type InvoiceCustomer array{
 *   kra_pin: string|null,
 *   name: string,
 * }
 * @phpstan-type InvoiceIssueProblem array{
 *   code: 'on_hold'|'no_profile'|'no_device'|'nothing_charged'|'key_removed'|'key_ended'|'wrong_environment'|'module_off'|'over_limit'|'plan_inactive'|'out_of_stock'|'item_gone'|'item_unclassified'|'item_vat'|'item_refused'|'kra_unreachable'|'failed',
 *   message: string,
 * }
 * @phpstan-type InvoiceIssue array{
 *   problem: InvoiceIssueProblem|null,
 *   status: 'waiting'|'failed',
 * }
 * @phpstan-type Invoice array{
 *   branch: string|null,
 *   contact_id: string,
 *   created_at: string,
 *   credit_notes: list<CreditNote>,
 *   credited: int,
 *   currency: 'KES',
 *   customer: InvoiceCustomer,
 *   customer_reference: string|null,
 *   due_on: string|null,
 *   from_before: bool,
 *   id: string,
 *   issue: InvoiceIssue|null,
 *   issued_on: string|null,
 *   kra: KRA|null,
 *   lines: list<InvoiceLine>,
 *   note: string|null,
 *   number: string|null,
 *   owed: int,
 *   paid: int,
 *   status: 'draft'|'waiting'|'refused'|'unconfirmed'|'unpaid'|'part_paid'|'overdue'|'paid'|'refund_due'|'cancelled',
 *   terms_days: int,
 *   test: bool,
 *   total: int,
 * }
 * @phpstan-type InvoiceChanges array{
 *   branch?: string|null,
 *   contact_id?: string,
 *   lines?: list<NewInvoiceLine>,
 *   note?: string|null,
 *   terms_days?: 0|7|14|30|45|60|90,
 * }
 * @phpstan-type InvoiceLine array{
 *   discount: int,
 *   name: string,
 *   quantity: string,
 *   quantity_unit: string|null,
 *   tax: int,
 *   tax_type: 'A'|'B'|'C'|'D'|'E'|null,
 *   total: int,
 *   unit_price: int,
 * }
 * @phpstan-type InvoiceSummary array{
 *   branch: string|null,
 *   contact_id: string,
 *   created_at: string,
 *   credit_notes: list<CreditNote>,
 *   credited: int,
 *   currency: 'KES',
 *   customer: InvoiceCustomer,
 *   customer_reference: string|null,
 *   due_on: string|null,
 *   from_before: bool,
 *   id: string,
 *   issue: InvoiceIssue|null,
 *   issued_on: string|null,
 *   kra: KRA|null,
 *   note: string|null,
 *   number: string|null,
 *   owed: int,
 *   paid: int,
 *   status: 'draft'|'waiting'|'refused'|'unconfirmed'|'unpaid'|'part_paid'|'overdue'|'paid'|'refund_due'|'cancelled',
 *   terms_days: int,
 *   test: bool,
 *   total: int,
 * }
 * @phpstan-type Item array{
 *   class_code: string|null,
 *   created_at: string,
 *   id: string,
 *   name: string,
 *   quantity_unit: string,
 *   tax_type: 'A'|'B'|'C'|'D'|'E',
 *   type: 'service'|'goods',
 *   unit_price: int,
 *   updated_at: string,
 * }
 * @phpstan-type ItemChanges array{
 *   class_code?: string|null,
 *   name?: string,
 *   quantity_unit?: 'U'|'KG'|'GRM'|'LTR'|'MTR'|'M2'|'M3'|'BX'|'PA'|'BG'|'BE'|'DZ'|'PR'|'SET'|'RO'|'ST'|'TNE',
 *   tax_type?: 'A'|'B'|'C'|'D'|'E',
 *   type?: 'service'|'goods',
 *   unit_price?: int,
 * }
 * @phpstan-type KRA array{
 *   control_unit_id: string|null,
 *   internal_data: string|null,
 *   invoice_number: string|null,
 *   problem: string|null,
 *   qr_url: string|null,
 *   signature: string|null,
 *   signed_at: string|null,
 *   status: 'waiting'|'signed'|'refused'|'unconfirmed',
 *   tax_total: int,
 * }
 * @phpstan-type Payment array{
 *   amount: int,
 *   created_at: string,
 *   currency: 'KES',
 *   id: string,
 *   invoice_id: string,
 *   invoice_number: string|null,
 *   kind: 'payment'|'refund',
 *   method: 'mpesa'|'bank'|'cash'|'cheque'|'card'|'credit',
 *   paid_on: string,
 *   reference: string|null,
 * }
 * @phpstan-type Taxpayer array{
 *   created_at: string,
 *   id: string,
 *   kra_pin: string,
 *   name: string,
 *   reference: string|null,
 *   test: bool,
 *   updated_at: string,
 * }
 * @phpstan-type TaxpayerChanges array{
 *   kra_pin?: string,
 *   name?: string,
 *   reference?: string|null,
 * }
 * @phpstan-type TaxpayerCreditNoteTax array{
 *   rate: int,
 *   tax: int,
 *   tax_type: 'A'|'B'|'C'|'D'|'E',
 *   total: int,
 * }
 * @phpstan-type TaxpayerCreditNote array{
 *   branch: string,
 *   created_at: string,
 *   currency: 'KES',
 *   id: string,
 *   kra: KRA,
 *   kra_number: int,
 *   lines: list<TaxpayerCreditNoteLine>,
 *   part: bool,
 *   reason: 'missing_quantity'|'missing_data'|'damaged'|'wasted'|'material_shortage'|'refund',
 *   reference: string,
 *   sale_id: string,
 *   taxes: list<TaxpayerCreditNoteTax>,
 *   taxpayer_id: string,
 *   test: bool,
 *   total: int,
 * }
 * @phpstan-type TaxpayerCreditNoteCorrection array{
 *   keep_goods?: bool,
 *   lines?: list<NewTaxpayerCreditNoteLine>,
 *   reason?: 'missing_quantity'|'missing_data'|'damaged'|'wasted'|'material_shortage'|'refund',
 * }
 * @phpstan-type TaxpayerCreditNoteEventData array{
 *   taxpayer_credit_note: TaxpayerCreditNote,
 * }
 * @phpstan-type TaxpayerCreditNoteEvent array{
 *   created_at: string,
 *   data: TaxpayerCreditNoteEventData,
 *   id: string,
 *   type: 'taxpayer_credit_note.signed'|'taxpayer_credit_note.refused'|'taxpayer_credit_note.unconfirmed',
 * }
 * @phpstan-type TaxpayerCreditNoteLine array{
 *   discount: int,
 *   kra_code: string,
 *   line: int,
 *   name: string,
 *   quantity: string,
 *   quantity_unit: string|null,
 *   returned: bool,
 *   tax: int,
 *   tax_type: 'A'|'B'|'C'|'D'|'E'|null,
 *   total: int,
 *   unit_price: int,
 * }
 * @phpstan-type TaxpayerDayReport array{
 *   branch: string,
 *   created_at: string,
 *   credit_notes: DaySummary,
 *   day: string,
 *   discounts: int,
 *   from: string,
 *   id: string,
 *   incomplete: int,
 *   items_sold: int,
 *   number: int,
 *   sales: DaySummary,
 *   software: string,
 *   taxpayer_id: string,
 *   to: string,
 * }
 * @phpstan-type TaxpayerItemProblem array{
 *   code: 'no_device'|'key_removed'|'key_ended'|'wrong_environment'|'module_off'|'kra_refused'|'kra_unreachable'|'failed',
 *   message: string,
 * }
 * @phpstan-type TaxpayerItem array{
 *   branch: string,
 *   class_code: string,
 *   created_at: string,
 *   id: string,
 *   in_stock: string|null,
 *   kra_code: string|null,
 *   name: string,
 *   origin: string,
 *   package_unit: string,
 *   problem: TaxpayerItemProblem|null,
 *   quantity_unit: string,
 *   reference: string,
 *   status: 'waiting'|'registered'|'failed',
 *   stock_problem: string|null,
 *   tax_type: 'A'|'B'|'C'|'D'|'E',
 *   taxpayer_id: string,
 *   type: 'service'|'goods'|'raw_material',
 *   unit_price: int,
 *   updated_at: string,
 * }
 * @phpstan-type TaxpayerItemChanges array{
 *   class_code?: string,
 *   name?: string,
 *   origin?: string,
 *   package_unit?: string,
 *   quantity_unit?: string,
 *   tax_type?: 'A'|'B'|'C'|'D'|'E',
 *   type?: 'service'|'goods'|'raw_material',
 *   unit_price?: int,
 * }
 * @phpstan-type TaxpayerItemEventData array{
 *   taxpayer_item: TaxpayerItem,
 * }
 * @phpstan-type TaxpayerItemEvent array{
 *   created_at: string,
 *   data: TaxpayerItemEventData,
 *   id: string,
 *   type: 'taxpayer_item.registered'|'taxpayer_item.failed',
 * }
 * @phpstan-type TaxpayerSale array{
 *   branch: string,
 *   created_at: string,
 *   currency: 'KES',
 *   customer_kra_pin: string|null,
 *   customer_name: string|null,
 *   id: string,
 *   kra: KRA,
 *   kra_number: int,
 *   lines: list<TaxpayerSaleLine>,
 *   payment_method: 'cash'|'credit'|'cash_and_credit'|'cheque'|'card'|'mobile_money'|'other',
 *   reference: string,
 *   taxes: list<TaxpayerCreditNoteTax>,
 *   taxpayer_id: string,
 *   test: bool,
 *   total: int,
 * }
 * @phpstan-type TaxpayerSaleCorrection array{
 *   customer_kra_pin?: string|null,
 *   customer_name?: string|null,
 *   lines?: list<NewTaxpayerSaleLine>,
 *   payment_method?: 'cash'|'credit'|'cash_and_credit'|'cheque'|'card'|'mobile_money'|'other',
 * }
 * @phpstan-type TaxpayerSaleEventData array{
 *   taxpayer_sale: TaxpayerSale,
 * }
 * @phpstan-type TaxpayerSaleEvent array{
 *   created_at: string,
 *   data: TaxpayerSaleEventData,
 *   id: string,
 *   type: 'taxpayer_sale.signed'|'taxpayer_sale.refused'|'taxpayer_sale.unconfirmed',
 * }
 * @phpstan-type TaxpayerSaleLine array{
 *   discount: int,
 *   kra_code: string,
 *   line: int,
 *   name: string,
 *   quantity: string,
 *   quantity_unit: string|null,
 *   tax: int,
 *   tax_type: 'A'|'B'|'C'|'D'|'E'|null,
 *   total: int,
 *   unit_price: int,
 * }
 * @phpstan-type TaxpayerStockMoveLine array{
 *   item_reference: string,
 *   name: string,
 *   quantity: string,
 * }
 * @phpstan-type TaxpayerStockMove array{
 *   branch: string,
 *   created_at: string,
 *   document_id: string|null,
 *   id: string,
 *   kind: 'bought'|'returned'|'counted_more'|'sold'|'discarded'|'counted_less',
 *   lines: list<TaxpayerStockMoveLine>,
 *   note: string|null,
 *   occurred_at: string,
 *   problem: string|null,
 *   status: 'held'|'waiting'|'sent'|'refused',
 *   taxpayer_id: string,
 * }
 * @phpstan-type ClassFilters array{
 *   query: string,
 * }
 * @phpstan-type ContactFilters array{
 *   query?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type DeviceFilters array{
 *   taxpayer_id?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type InvoiceFilters array{
 *   query?: string,
 *   contact_id?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type ItemFilters array{
 *   query?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type PaymentFilters array{
 *   invoice_id?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerCreditNoteFilters array{
 *   taxpayer_id?: string,
 *   sale_id?: string,
 *   reference?: string,
 *   status?: 'waiting'|'signed'|'refused'|'unconfirmed',
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerDayReportFilters array{
 *   taxpayer_id?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerItemFilters array{
 *   taxpayer_id?: string,
 *   branch?: string,
 *   reference?: string,
 *   status?: 'waiting'|'registered'|'failed',
 *   query?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerSaleFilters array{
 *   taxpayer_id?: string,
 *   reference?: string,
 *   status?: 'waiting'|'signed'|'refused'|'unconfirmed',
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerStockMoveFilters array{
 *   taxpayer_id?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type TaxpayerFilters array{
 *   query?: string,
 *   reference?: string,
 *   limit?: int,
 *   after?: string|null,
 * }
 * @phpstan-type WebhookEvent Event|TaxpayerCreditNoteEvent|TaxpayerItemEvent|TaxpayerSaleEvent
 */
final class Types
{
    private function __construct()
    {
    }
}
