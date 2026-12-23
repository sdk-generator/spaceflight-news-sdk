<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTO\Article;
use \TypedArray\TypedCollection;

final class PaginatedArticleListResults extends TypedCollection
{
    protected Article $type;
}
