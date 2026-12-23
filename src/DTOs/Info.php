<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\Strings;

final class Info extends DTO
{
    #[Required]
    public Strings $news_sites;

    #[Required]
    public string $version;
}
