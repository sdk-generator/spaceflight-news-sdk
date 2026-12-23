<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\Enums\V4\Articles\Get\QueryOrdering;
use \TypedArray\TypedCollection;

final class ArticlesListQueryOrdering extends TypedCollection
{
    protected QueryOrdering $type;
}
