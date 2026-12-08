<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Resources\V4;

final class Articles extends \SpaceflightNewsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v4/articles/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Paginated\\ArticleList',
    ];

    public function get(?\SpaceflightNewsSDK\Params\Query\V4\Articles\Get $query = null): \SpaceflightNewsSDK\DTOs\Paginated\ArticleList
    {
        /** @var \SpaceflightNewsSDK\DTOs\Paginated\ArticleList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/v4/articles/{id}/',
        'security' => [
            [],
        ],
        'responseType' => '\\SpaceflightNewsSDK\\DTOs\\Article',
    ];

    public function getById(int $id): \SpaceflightNewsSDK\DTOs\Article
    {
        /** @var \SpaceflightNewsSDK\DTOs\Article $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: ['id' => $id]);
        return $result;
    }
}
