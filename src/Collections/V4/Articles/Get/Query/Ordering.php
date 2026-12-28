<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections\V4\Articles\Get\Query;

use \SpaceflightNewsSDK\Enums\QueryOrdering;
use \TypedArray\TypedCollection;

final class Ordering extends TypedCollection
{
    protected QueryOrdering $type;
}
