<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Blog;
use \TypedArray\TypedCollection;

final class PaginatedBlogListResults extends TypedCollection
{
    protected Blog $type;
}
