<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

/** @extends \TypedArray\TypedArray<\SpaceflightNewsSDK\DTOs\Event> */
final class EventArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \SpaceflightNewsSDK\DTOs\Event::class;
}
