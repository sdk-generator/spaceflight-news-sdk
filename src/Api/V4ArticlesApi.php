<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SpaceflightNewsSDK\SpaceflightNewsSDK;
use \SpaceflightNewsSDK\DTOs\{Article, PaginatedArticleList};
use \SpaceflightNewsSDK\Query\EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPub08d1989667ed1c94;

final class V4ArticlesApi extends SpaceflightNewsSDK
{
    public static function get(
        ?EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPub08d1989667ed1c94 $query = null,
        ?Connector $connector = null,
    ): PaginatedArticleList {
        return self::call(
            method: Methods::GET,
            uri: '/v4/articles/',
            query: $query,
            requirements: [
                [],
            ],
            responses: [200 => PaginatedArticleList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        int $id,
        ?Connector $connector = null,
    ): Article {
        return self::call(
            method: Methods::GET,
            uri: '/v4/articles/{id}/',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
            ],
            responses: [200 => Article::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
