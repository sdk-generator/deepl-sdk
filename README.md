# DeepL SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/deepl-sdk.svg)](https://packagist.org/packages/sdk-generator/deepl-sdk)

**DeepL text and document translation, glossaries and writing improvement as typed PHP.**

Translate text and documents, manage glossaries, read usage and languages, and use the writing assistant, all generated from the OpenAPI document DeepL publishes.

> Unofficial. Not affiliated with, endorsed by or supported by DeepL. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/deepl-sdk:^0.6.0"
```

## Quick start

Check character usage for a DeepL API Pro account. For API Free, select the second server with `UsageApi::SERVERS[1]`. Set `DEEPL_AUTH_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \DeepLSDK\Api\V2\UsageApi;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$key = getenv('DEEPL_AUTH_KEY') ?: throw new RuntimeException('Set DEEPL_AUTH_KEY.');
$connector = new Connector(
    UsageApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['auth_header' => ApiKey::header('Authorization', 'DeepL-Auth-Key ' . $key)]),
);

$usage = UsageApi::get(connector: $connector);
echo $usage->character_count, " characters used\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 66 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/deepl-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `DeepLSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\DeepLSDK\DeepLSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

66 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `glossaries` | 13 |
| `style_rules` | 10 |
| `spoken-terms` | 8 |
| `admin` | 7 |
| `translation_memories` | 7 |
| `style_profiles` | 5 |
| `document` | 3 |
| `languages` | 3 |
| `jobs` | 2 |
| `write` | 2 |
| `voice` | 2 |
| `quality-evaluations` | 1 |

…and 3 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Good to know

- DeepL publishes official libraries; this one is generated from the contract and is unofficial.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://developers.deepl.com/docs)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
