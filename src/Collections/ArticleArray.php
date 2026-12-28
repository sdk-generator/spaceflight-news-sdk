<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Article;
use \TypedArray\TypedCollection;

final class ArticleArray extends TypedCollection
{
    protected Article $type;
}
