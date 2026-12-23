<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SpaceflightNewsSDK\SpaceflightNewsSDK;
use \SpaceflightNewsSDK\DTOs\{Blog, PaginatedBlogList};
use \SpaceflightNewsSDK\Query\EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPub08d1989667ed1c94;

final class V4BlogsApi extends SpaceflightNewsSDK
{
    public static function get(
        ?EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPub08d1989667ed1c94 $query = null,
        ?Connector $connector = null,
    ): PaginatedBlogList {
        return self::call(
            method: Methods::GET,
            uri: '/v4/blogs/',
            query: $query,
            requirements: [
                [],
            ],
            responses: [200 => PaginatedBlogList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        int $id,
        ?Connector $connector = null,
    ): Blog {
        return self::call(
            method: Methods::GET,
            uri: '/v4/blogs/{id}/',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
            ],
            responses: [200 => Blog::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
