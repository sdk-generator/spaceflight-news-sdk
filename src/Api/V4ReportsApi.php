<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SpaceflightNewsSDK\SpaceflightNewsSDK;
use \SpaceflightNewsSDK\DTOs\{PaginatedReportList, Report};
use \SpaceflightNewsSDK\Query\ReportsListQuery;

final class V4ReportsApi extends SpaceflightNewsSDK
{
    public static function get(
        ?ReportsListQuery $query = null,
        ?Connector $connector = null,
    ): PaginatedReportList {
        return self::call(
            method: Methods::GET,
            uri: '/v4/reports/',
            query: $query,
            requirements: [
                [],
            ],
            responses: [200 => PaginatedReportList::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        int $id,
        ?Connector $connector = null,
    ): Report {
        return self::call(
            method: Methods::GET,
            uri: '/v4/reports/{id}/',
            path: new UriParams(['id' => $id]),
            requirements: [
                [],
            ],
            responses: [200 => Report::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
