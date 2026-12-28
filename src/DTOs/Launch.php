<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Launch extends DTO
{
    #[Required]
    public string $launch_id;

    #[ResponseOnly]
    public string $provider;
}
