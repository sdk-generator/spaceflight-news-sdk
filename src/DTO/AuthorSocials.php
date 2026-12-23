<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AuthorSocials extends DTO
{
    public string $bluesky;

    public string $instagram;

    public string $linkedin;

    public string $mastodon;

    public string $x;

    public string $youtube;
}
