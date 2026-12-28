<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\{AuthorArray, EventArray, LaunchArray};

final class Article extends DTO
{
    #[Required]
    public AuthorArray $authors;

    #[Required]
    public EventArray $events;

    public bool $featured;

    #[ResponseOnly]
    public int $id;

    #[Required, Length(max: 500)]
    public string $image_url;

    #[Required]
    public LaunchArray $launches;

    #[ResponseOnly]
    public string $news_site;

    #[Required]
    public string $published_at;

    #[Required]
    public string $summary;

    #[Required, Length(max: 500)]
    public string $title;

    #[ResponseOnly]
    public string $updated_at;

    #[Required, Length(max: 500)]
    public string $url;
}
