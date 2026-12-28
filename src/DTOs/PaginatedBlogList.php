<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SpaceflightNewsSDK\Collections\BlogArray;

final class PaginatedBlogList extends DTO
{
    #[Required]
    public int $count;

    public ?string $next;

    public ?string $previous;

    #[Required]
    public BlogArray $results;
}
