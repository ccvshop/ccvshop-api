# Changelog CCV Shop API SDK

## [v0.8.0] - 2026-12-18

### Added
- Added support for Guzzle 8. The SDK now requires `guzzlehttp/guzzle` `^7.5 || ^8.0`, so your project decides which major version it uses.
  - Guzzle 8 also needs `guzzlehttp/psr7` 3.x and `guzzlehttp/promises` 3.x. If other packages in your project still require the 2.x versions, Composer keeps you on Guzzle 7.

### Changed
- The `accept-language` header is no longer sent when no language is set with `setAcceptLanguage()`. Before, it was sent as an empty header. Guzzle 8 rejects a header without a value.
- The PHP constraint is now `^7.4 || ^8.0` (was `>=7.4|^8.3`). PHP 7.4 and 8.0 to 8.5 are supported; an untested future PHP 9 is no longer allowed.

## [v0.7.0] - 2026-11-24

### Removed
- Removed the `nesbot/carbon` dependency. The SDK no longer constrains which Carbon version your project uses, so it works with older Laravel versions on Carbon 2 as well as Laravel 13 on Carbon 3.
  - If your project uses Carbon but only got it through this SDK, add `nesbot/carbon` to your own `composer.json`.

## [v0.6.0] - 2026-06-16

### Added
- Added `Brands` endpoint to the CCV Shop API SDK.
- Added `Brands` resource with endpoints for retrieving a brand by ID and retrieving all brands.
- Added `BrandsCollection` resource.

## [v0.5.0] - 2026-05-19

### Added
- Added `FiscalCashupSignatures` endpoint to the CCV Shop API SDK.
- Added `FiscalCashupSignature` resource with support for retrieving by ID, retrieving by cashup, and patching status and `fiskaly_cash_point_closing_id`.
- Added `FiscalCashupSignatureCollection` resource.

## [v0.4.0] - 2026-04-25

### Added
- Added ApiClient::$creditPointMutations and ApiClient::$productRelevant; old creditpointMutations and productsRelevant are deprecated.
- Added ResourceFactory::create(ApiClient $apiClient, string $resourceClass).
- Composer dependency constraints/minimum stability were moved from dev-oriented constraints to stable release constraints.

### Changed
- `ApiClient::getEndpoint()` now throws an `InvalidArgumentException` for unknown endpoint names.
- Renamed Endpoint objects to match the resources and api endpoint urls.
  - `CashupInvoices` -> `CashUpInvoices`
  - `CreditpointMutations` -> `CreditPointMutations`
  - `ProductAttributesValues` -> `ProductAttributeValues`
  - `ProductsRelevant` -> `ProductRelevant`
- Renamed Resource objects to match the Endpoint and api endpoint urls.
  - `Cashup` -> `CashUp`
  - `CashupInvoice` -> `CashUpInvoice`
  - `Creditpoint` -> `CreditPoint`
  - `CreditpointCollection` -> `CreditPointCollection`
  - `CreditpointMutation` -> `CreditPointMutation`
  - `CreditpointMutationCollection` -> `CreditPointMutationCollection`

### Fixed
- `CreditPointMutations::getResourceObject()` now returns a `CreditPointMutation` resource instead of a `CreditPoint` resource.

### BREAKING CHANGES
- Changed - `credentials.permissions` is an object with [`delete`, `get`, `patch`, `post`] as properties. Those properties are arrays.
- Changed - `credentials.link_by_access_token` changed from a bool to a string. Now it matches the API specs.

### DEPRECATIONS
- Deprecation - `apiclient.creditpointMutations` is deprecated. Use `apiclient.creditPointMutations`.
- Deprecation - `apiclient.productsRelevant` is deprecated. Use `apiclient.productRelevant`.

## [v0.3.2] - 2026-02-20

### Added
- New resource invoices
- New resource cashupinvoices

## [v0.3.1] - 2026-01-05

### Added
- Added support for the `page_title` and `short_description` fields in
\CCVShop\Api\Resources\Product::getPostData(), ensuring these values are included in Product `POST` and `PATCH` requests.

## [v0.3] - 2025-09-18

### Added
- A README.md file to help guide new users.
- \CCVShop\Api\Factory\ApiCredentialFactory can now be used to easy create credential objects
- \CCVShop\Api\Factory\ApiClientFactory::create() can be used to easy add a custom httpClient. Ideal to mock calls during tests.

## [v0.2] - 2025-09-17

### Added
- New resource apppsp
- New resource apppsppaymethods
- Each endpoint has a method `getResourceObject` and `getResourceCollectionObject` to create an empty resource object.

### Changed
- Upgraded dependencies

## [v0.1] – 2025-09-08

Initial public release of the CCV Shop API SDK.
This SDK provides PHP developers with a structured way to interact with the CCV Shop API.
It replaces the old `dev-master` builds and introduces several breaking changes.

### Breaking Changes

- Several `put()` methods have been removed in favor of `putFor()` to better describe parent resources.

| Removed                                             | In favor of                                    |
|-----------------------------------------------------|------------------------------------------------|
| `\CCVShop\Api\Endpoints\CreditPoints::put`          | `\CCVShop\Api\Endpoints\CreditPoints::putFor`  |
| `\CCVShop\Api\Endpoints\OrderLabels::put`           | `\CCVShop\Api\Endpoints\OrderLabels::putFor`   |
| `\CCVShop\Api\Endpoints\OrderLabels::putOrderLabel` | `\CCVShop\Api\Endpoints\OrderLabels::putFor`   |
| `\CCVShop\Api\Endpoints\ProductLabels::put`         | `\CCVShop\Api\Endpoints\ProductLabels::putFor` |
| `\CCVShop\Api\Endpoints\ProductPhotos::put`         | `\CCVShop\Api\Endpoints\ProductPhotos::putFor` |

### Added

- First tagged release on [Packagist](https://packagist.org/).
- Basic endpoint coverage for common resources:
    - Orders
    - Products
    - Customers
    - Webshops
- Helper methods for authentication and making requests against the CCV Shop API.
- Consistent exception handling for failed API requests.

### Changed

- API calls now return structured models instead of raw arrays where possible.
- Standardized method names across endpoints to be more consistent (`getAll`, `getById`, `post`, `putFor`, `delete`).

### Deprecated

- Use of the `dev-master` build is no longer recommended.
- Old `put()` signatures are fully removed in favor of `putFor()`.
