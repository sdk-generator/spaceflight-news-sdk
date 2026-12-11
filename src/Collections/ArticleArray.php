<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

/** @extends \TypedArray\TypedArray<\SpaceflightNewsSDK\DTOs\Article> */
final class ArticleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Article::class;
}
