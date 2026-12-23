<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\DTOs\Author\Socials;

final class Author extends DTO
{
    #[Required, Length(max: 250)]
    public string $name;

    public ?Socials $socials;
}
