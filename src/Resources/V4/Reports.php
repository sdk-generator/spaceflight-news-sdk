<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Resources\V4;

final class Reports extends \SpaceflightNewsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v4/reports/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Paginated\\ReportList',
    ];

    public function get(?\SpaceflightNewsSDK\Params\Query\V4\Reports\Get $query = null): \SpaceflightNewsSDK\DTOs\Paginated\ReportList
    {
        /** @var \SpaceflightNewsSDK\DTOs\Paginated\ReportList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v4/reports/{id}/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Report',
    ];

    public function getById(int $id): \SpaceflightNewsSDK\DTOs\Report
    {
        /** @var \SpaceflightNewsSDK\DTOs\Report $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}
