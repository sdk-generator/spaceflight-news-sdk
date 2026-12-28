# Spaceflight News SDK for PHP: operations

[All 7 operations](#operation-index) are available under `SpaceflightNewsSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Socials`](../src/DTOs/Author/Socials.php) in this SDK.

```php
use \SpaceflightNewsSDK\DTOs\Author\Socials;
```

## Enum example

Items of [`OrderingList`](../src/Collections/V4/Reports/Get/Query/Ordering.php) use [`QueryOrdering`](../src/Enums/V4/Reports/Get/QueryOrdering.php). This example uses the wire value `-published_at`.

```php
use \SpaceflightNewsSDK\Collections\V4\Reports\Get\Query\Ordering as OrderingList;
use \SpaceflightNewsSDK\Enums\V4\Reports\Get\QueryOrdering;

$values = new OrderingList([QueryOrdering::PublishedAt]);
```

## Operation index

| Operation | HTTP | Path | Method under `SpaceflightNewsSDK\Api` |
| --- | --- | --- | --- |
| articles_list | GET | `/v4/articles/` | [`V4\ArticlesApi::get()`](../src/Api/V4/ArticlesApi.php#L16) |
| articles_retrieve | GET | `/v4/articles/{id}/` | [`V4\ArticlesApi::getById()`](../src/Api/V4/ArticlesApi.php#L32) |
| blogs_list | GET | `/v4/blogs/` | [`V4\BlogsApi::get()`](../src/Api/V4/BlogsApi.php#L16) |
| blogs_retrieve | GET | `/v4/blogs/{id}/` | [`V4\BlogsApi::getById()`](../src/Api/V4/BlogsApi.php#L32) |
| info_retrieve | GET | `/v4/info/` | [`V4\InfoApi::get()`](../src/Api/V4/InfoApi.php#L14) |
| reports_list | GET | `/v4/reports/` | [`V4\ReportsApi::get()`](../src/Api/V4/ReportsApi.php#L16) |
| reports_retrieve | GET | `/v4/reports/{id}/` | [`V4\ReportsApi::getById()`](../src/Api/V4/ReportsApi.php#L32) |
