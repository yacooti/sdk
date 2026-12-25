# Yacooti for PHP

Add customers, write invoices, have KRA sign them and record what's paid, from your own software. If other businesses use your software, have their sales signed too.

It needs PHP 8.1 or later with its curl extension, and nothing else. The guides, and every call and field, are at <https://yacooti.com/developers>.

```
composer require yacooti/sdk
```

## Start

An owner or admin of your workspace makes a key on the API keys page. Keep it on your server, in the environment variable `YACOOTI_KEY`.

```php
use Yacooti\Yacooti;

$client = new Yacooti();

$contact = $client->contacts->create(
    ['name' => 'Kilele Supplies Ltd', 'kra_pin' => 'P051234567X'],
    idempotencyKey: 'order-1042-contact',
);

$invoice = $client->invoices->create(
    [
        'contact_id' => $contact['id'],
        'lines' => [['item_id' => '0d8a6c52-7a3e-4f0b-8f57-2f9b7c1d4e21', 'quantity' => '2']],
    ],
    idempotencyKey: 'order-1042-draft',
);

$client->invoices->issue($invoice['id'], idempotencyKey: 'order-1042-issue');
```

Issuing answers before KRA has. Hear when the invoice is signed with a [webhook](#webhooks), or read it again after a few seconds:

```php
$invoice = $client->invoices->get($invoice['id']);
if ($invoice['kra'] !== null && $invoice['kra']['status'] === 'signed') {
    file_put_contents("{$invoice['number']}.pdf", $client->invoices->pdf($invoice['id']));
}
```

KRA allows one original of an invoice, and the first PDF anyone takes is it. Save it, because every later one is marked as a copy.

What comes back is a plain array, just as the documentation shows it. Money is in whole cents and includes VAT. Quantities can be sent as text or numbers, and days are text such as `'2026-12-25'`.

[PHPStan](https://phpstan.org) knows every field. To name one of the types in a class of yours, import it: `@phpstan-import-type Invoice from \Yacooti\Types`.

## Every call

| | |
| --- | --- |
| `$client->contacts` | `list`, `create`, `get`, `update` |
| `$client->items` | `list`, `create`, `get`, `update` |
| `$client->invoices` | `list`, `create`, `get`, `update`, `delete`, `issue`, `pdf` |
| `$client->payments` | `list`, `create` |

If you sign for your customers:

| | |
| --- | --- |
| `$client->taxpayers` | `list`, `create`, `get`, `update` |
| `$client->devices` | `list`, `create`, `get` |
| `$client->classes` | `search` |
| `$client->taxpayerItems` | `list`, `create`, `get`, `update` |
| `$client->taxpayerStockMoves` | `list`, `create`, `get`, `resend` |
| `$client->taxpayerSales` | `list`, `create`, `get`, `resend` |
| `$client->taxpayerCreditNotes` | `list`, `create`, `get`, `resend` |
| `$client->taxpayerDayReports` | `list`, `get` |

## Lists

Going through a list fetches the pages after the first by itself:

```php
foreach ($client->payments->list(['invoice_id' => $invoice['id']]) as $payment) {
    echo $payment['amount'], "\n";
}
```

For one page at a time, use its `data`, and `nextPage()` for the one after, which is null after the last.

A filter that's null is refused, since leaving it out in silence would give you everyone's payments instead of one invoice's.

## Doing things once

Give calls that make something an `idempotencyKey` of your own, such as your order's number and what the call does. The same call sent again within 24 hours with the same one is done only once, even if your software stopped in between.

If you leave it out, the library makes one up. Its own second tries are then safe, but calling the method again makes a second invoice.

## When something goes wrong

The library tries again by itself, twice, when there's no answer, a 5xx or a 429. After that, or for anything else, it throws an exception:

```php
use Yacooti\Exceptions\ApiException;
use Yacooti\Exceptions\NoAnswerException;

try {
    $client->invoices->issue($invoice['id'], idempotencyKey: 'order-1042-issue');
} catch (ApiException $error) {
    // Yacooti said no. Go by errorCode, which doesn't change.
    error_log("$error->errorCode: {$error->getMessage()} ($error->field, $error->requestId)");
} catch (NoAnswerException $error) {
    // It may have been done. Send it again with the same key to find out.
    error_log("No answer to $error->idempotencyKey");
}
```

`errorCode` is what the documentation calls `code`. `ApiException` has a kind for each sort of refusal: `InvalidRequestException`, `AuthenticationException`, `PermissionDeniedException`, `NotFoundException`, `ConflictException`, `RateLimitException` and `ServerException`. [Every code is explained here](https://yacooti.com/developers/errors).

A PDF whose answer was lost isn't asked for again, as it may have been the original.

## Webhooks

`Webhook::read` checks that what came is from Yacooti, and reads it:

```php
use Yacooti\Exceptions\SignatureException;
use Yacooti\Webhook;

try {
    $event = Webhook::read(
        file_get_contents('php://input'),
        $_SERVER['HTTP_YACOOTI_SIGNATURE'] ?? null,
        getenv('YACOOTI_WEBHOOK_SECRET'),
    );
} catch (SignatureException) {
    http_response_code(400);
    exit;
}

// Save $event here, unless you've had its id. Do the work later.
error_log("{$event['type']} {$event['id']}");
http_response_code(204);
```

Give it the body exactly as it came. In Laravel that's `$request->getContent()`, with `$request->header('Yacooti-Signature')`, and the route has to be left out of CSRF protection.

## Settings

```php
$client = new Yacooti('yac_test_...', timeout: 30, maxRetries: 2);
```

`timeout` is for each try, in seconds. While someone waits for a page to load, give it less, or make the call from a queue.

In Laravel, read the key in a file in `config/` and give it to `new Yacooti(...)`, as `.env` isn't read once the config is cached.
