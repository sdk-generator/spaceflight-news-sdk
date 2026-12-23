<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\Enums\V4\Blogs\Get\QueryOrdering;
use \TypedArray\TypedCollection;

final class BlogsListQueryOrdering extends TypedCollection
{
    protected QueryOrdering $type;
}
