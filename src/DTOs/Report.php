<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\ReportAuthors;

final class Report extends DTO
{
    #[Required]
    public ReportAuthors $authors;

    #[ResponseOnly]
    public int $id;

    #[Required, Length(max: 500)]
    public string $image_url;

    #[ResponseOnly]
    public string $news_site;

    #[Required]
    public string $published_at;

    public string $summary;

    #[Required, Length(max: 500)]
    public string $title;

    #[ResponseOnly]
    public string $updated_at;

    #[Required, Length(max: 500)]
    public string $url;
}
