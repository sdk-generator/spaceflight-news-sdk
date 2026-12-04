<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections\Paginated\ArticleList;

/** @extends \SDKGenerator\Runtime\TypedArray<\SpaceflightNewsSDK\DTOs\Article> */
final class ResultsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Article::class;
}
