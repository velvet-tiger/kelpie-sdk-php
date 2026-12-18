# Kelpie PHP SDK

PHP client for the [Kelpie](https://github.com/velvet-tiger/kelpie) CRM public `/v1` API.

Use this package from any PHP app to create and read People, Companies, Positions, Deals, Partnerships, Opportunities, and Lists over the same API the Kelpie UI and agents use.

## Install

```bash
composer require kelpie/sdk-php
```

Until the package is on Packagist, require it from GitHub:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "git@github.com:velvet-tiger/kelpie-sdk-php.git"
    }
  ],
  "require": {
    "kelpie/sdk-php": "^0.2"
  }
}
```

Or from a local path checkout:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../kelpie-sdk-php"
    }
  ],
  "require": {
    "kelpie/sdk-php": "*"
  }
}
```

Requires PHP 8.2+ and Guzzle 7.19.1+.

## Configure

```php
use Kelpie\Sdk\Client;
use Kelpie\Sdk\Configuration;

$client = new Client(new Configuration(
    baseUrl: getenv('KELPIE_BASE_URL') ?: 'https://kelpie.example.com',
    apiKey: getenv('KELPIE_API_KEY') ?: '',
));
```

- `baseUrl` — deployment origin only (no trailing slash, no `/v1`). The SDK appends `/v1`.
- `apiKey` — a workspace key (`kp_live_…`) or personal key (`kp_user_…`) from Admin → API keys or Account → API keys.

The workspace is implicit in the key. There is no workspace header.

Wire conventions (auth, pagination, errors, writes) are documented in Kelpie's [API and webhooks](../kelpie-crm/docs/agents/api-and-webhooks.md) guide.

## Quick examples

### People

```php
$person = $client->people()->create([
    'name' => 'Alex Rivera',
    'email' => 'alex@acme.test',
    'preferred_channel' => 'email',
]);

$page = $client->people()->listFiltered(q: 'alex', companyIds: ['com_01…'], limit: 50);
$person = $client->people()->get($person->id);
$client->people()->update($person->id, ['summary' => 'Champion at Acme']);
$client->people()->delete($person->id);
```

Find a person by exact email, ignoring case. The API has no email filter, so the SDK searches with `q` and keeps only an exact match:

```php
$person = $client->people()->findByEmail('alex@acme.test'); // ?Person
```

### Positions

```php
$position = $client->positions()->create([
    'person_id' => $person->id,
    'company_id' => $company->id,
    'title' => 'CTO',
]);

$page = $client->positions()->listFiltered(
    personIds: [$person->id],
    companyIds: [$company->id],
);

// Only the title is updatable. Re-pointing a link is a delete and a create.
$client->positions()->update($position->id, ['title' => 'CEO']);
```

Job title lives on Position, never on Person.

### Companies

```php
$company = $client->companies()->create([
    'name' => 'Acme',
    'domain' => 'acme.test',
    'stage' => 'startup',
]);

$page = $client->companies()->listFiltered(q: 'acme', personIds: ['per_01…']);
```

### Deals

```php
$deal = $client->deals()->create([
    'name' => 'Acme renewal',
    'company_id' => $company->id,
    'stage_id' => 'stage_01…',
    'value_cents' => 10000,
    'currency' => 'USD',
]);

$page = $client->deals()->listFiltered(q: 'renewal', companyIds: [$company->id]);
```

Money is integer cents plus a currency code. No floats.

### Partnerships

```php
$partnership = $client->partnerships()->create([
    'name' => 'Acme co-marketing',
    'company_id' => $company->id,
    'stage_id' => 'stage_01…',
    'kind' => 'Co-marketing',
]);

$page = $client->partnerships()->listFiltered(kind: 'Co-marketing');
```

### Opportunities

```php
$opportunity = $client->opportunities()->create([
    'name' => 'Y Combinator',
    'kind' => 'Accelerator',
    'stage_id' => 'stage_01…',
]);

$page = $client->opportunities()->listFiltered(kind: 'Accelerator');
```

Opportunity is not a Salesforce-style alias for Deal. Use it for grants, accelerators, tenders, press, and speaking.

### Lists

```php
$list = $client->lists()->create([
    'name' => 'VIP contacts',
    'target_type' => 'person',
]);

$page = $client->lists()->listFiltered(q: 'VIP', targetType: 'person');

$member = $client->lists()->addMember($list->id, [
    'target_type' => 'person',
    'target_id' => $person->id,
]);

$members = $client->lists()->members($list->id);
$memberships = $client->lists()->membershipsFor('person', $person->id);

$client->lists()->removeMember($list->id, $member->id);
```

A list holds records of one type. `target_type` is fixed at creation.

## Cursor pagination

Lists return `{ data, next_cursor }`. Walk every page with `paginate()`:

```php
foreach ($client->deals()->paginate(['q' => 'renewal', 'limit' => 100]) as $deal) {
    echo $deal->name, PHP_EOL;
}
```

Or call `list()` / `listFiltered()` yourself and follow `Page::$nextCursor`.

Id filters repeat on the wire: `company_id=com_1&company_id=com_2` (up to 200). Pass PHP arrays; the SDK expands them.

## Writes and idempotency

- `create(array $body, ?string $idempotencyKey = null)` — `POST`. Optional `Idempotency-Key` header; a replay within 24 hours returns the original response.
- `update(string $id, array $body)` — `PATCH`. Send only fields that change. `null` clears a nullable field.
- `delete(string $id)` — `DELETE`, returns `204`.

Request bodies use `snake_case`, matching the API. Model properties use camelCase where the wire uses multi-word names (`companyId`, `valueCents`, …) for readability in PHP; create/update bodies still use wire names (`company_id`, `value_cents`).

## Errors

Failed responses throw `Kelpie\Sdk\Exception\ApiException`:

```php
use Kelpie\Sdk\Exception\ApiException;

try {
    $client->people()->create(['email' => 'not-a-name']);
} catch (ApiException $e) {
    // HTTP status: 422
    $e->getStatusCode();
    // Machine code: validation_failed
    $e->getErrorCode();
    // Field-level details from the API
    $e->getDetails();

    if ($e->isRateLimited()) {
        // Honour Retry-After (seconds) and back off
        sleep($e->getRetryAfter() ?? 60);
    }
}
```

Default API rate limit is 600 requests per 60 seconds per key.

## v1 scope

| Included | Not included (yet) |
| --- | --- |
| People, Companies, Positions, Deals, Partnerships, Opportunities, Lists | Notes, Search, Webhooks |
| List members and `list-memberships` | Session auth, MCP, forms, handbook |
| List / get / create / update / delete | Import / export, agent tasks |
| Cursor pagination, idempotency key, error mapping | Laravel ServiceProvider / Facade |
| Framework-agnostic Composer package | |

Add further resources with the same `AbstractResource` pattern when Aurabox needs them.

## Development

```bash
composer install
composer test
composer phpstan
```

## License

AGPL-3.0-only — same license as Kelpie core.
