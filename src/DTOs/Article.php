<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\{ArticleAuthors, ArticleEvents, ArticleLaunches};

final class Article extends DTO
{
    #[Required]
    public ArticleAuthors $authors;

    #[Required]
    public ArticleEvents $events;

    public bool $featured;

    #[ResponseOnly]
    public int $id;

    #[Required, Length(max: 500)]
    public string $image_url;

    #[Required]
    public ArticleLaunches $launches;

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
