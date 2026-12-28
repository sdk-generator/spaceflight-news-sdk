<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections\V4\Reports\Get\Query;

use \SpaceflightNewsSDK\Enums\V4\Reports\Get\QueryOrdering;
use \TypedArray\TypedCollection;

final class Ordering extends TypedCollection
{
    protected QueryOrdering $type;
}
