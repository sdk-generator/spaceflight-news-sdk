# Spaceflight News SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/spaceflight-news-sdk.svg)](https://packagist.org/packages/sdk-generator/spaceflight-news-sdk)

**Spaceflight news, blogs and reports as typed PHP, no API key.**

Search and filter articles, blogs and reports about spaceflight from dozens of news sites, read one by id and get the list of sites, with typed answers and no key to manage.

> Unofficial. Not affiliated with, endorsed by or supported by The Space Devs. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/spaceflight-news-sdk:^0.6.0"
```

## Quick start

Find up to five articles that mention Starship.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKRuntime\Connector;
use \SpaceflightNewsSDK\Api\V4\ArticlesApi;
use \SpaceflightNewsSDK\Query\V4\Articles\Get as ArticleQuery;

$connector = new Connector(ArticlesApi::SERVERS[0]['url'], http_errors: true);

$query = new ArticleQuery(['search' => 'starship', 'limit' => 5]);
$page = ArticlesApi::get($query, connector: $connector);
foreach ($page->results as $article) {
    echo $article->title, "\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 7 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/spaceflight-news-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `SpaceflightNewsSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\SpaceflightNewsSDK\SpaceflightNewsSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

7 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `articles` | 2 |
| `blogs` | 2 |
| `reports` | 2 |
| `info` | 1 |

## Good to know

- The contract the service publishes differs from what it answers in three places; the SDK follows the corrected contract (see NOTICE.md).
- The API is free to use; consider supporting The Space Devs.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://api.spaceflightnewsapi.net/v4/docs/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
