<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

/** @extends \TypedArray\TypedArray<\SpaceflightNewsSDK\DTOs\Author> */
final class AuthorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Author::class;
}
