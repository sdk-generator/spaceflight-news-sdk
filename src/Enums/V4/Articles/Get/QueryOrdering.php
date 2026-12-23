<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Enums\V4\Articles\Get;

enum QueryOrdering: string
{
    case PublishedAt = '-published_at';
    case UpdatedAt = '-updated_at';
    case PublishedAt2 = 'published_at';
    case UpdatedAt2 = 'updated_at';
}
