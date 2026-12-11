<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

/** @extends \TypedArray\TypedArray<\SpaceflightNewsSDK\DTOs\Blog> */
final class BlogArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Blog::class;
}
