<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

/** @extends \TypedArray\TypedArray<\SpaceflightNewsSDK\DTOs\Launch> */
final class LaunchArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Launch::class;
}
