<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Event extends DTO
{
    #[Required, Range(min: -2147483648, max: 2147483647)]
    public int $event_id;

    #[ResponseOnly]
    public string $provider;
}
