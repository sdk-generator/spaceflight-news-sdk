<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Author extends DTO
{
    #[Required, Length(max: 250)]
    public string $name;

    public ?AuthorSocials $socials;
}
