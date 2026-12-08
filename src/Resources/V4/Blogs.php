<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Resources\V4;

final class Blogs extends \SpaceflightNewsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v4/blogs/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Paginated\\BlogList',
    ];

    public function get(?\SpaceflightNewsSDK\Params\Query\V4\Blogs\Get $query = null): \SpaceflightNewsSDK\DTOs\Paginated\BlogList
    {
        /** @var \SpaceflightNewsSDK\DTOs\Paginated\BlogList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v4/blogs/{id}/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Blog',
    ];

    public function getById(int $id): \SpaceflightNewsSDK\DTOs\Blog
    {
        /** @var \SpaceflightNewsSDK\DTOs\Blog $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}
