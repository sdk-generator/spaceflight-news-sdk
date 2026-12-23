<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs\Author;

use \SDKRuntime\Models\DTO;

final class Socials extends DTO
{
    public string $bluesky;

    public string $instagram;

    public string $linkedin;

    public string $mastodon;

    public string $x;

    public string $youtube;
}
