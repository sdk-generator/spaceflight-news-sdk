<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\Enums\V4\Reports\Get\QueryOrdering;
use \TypedArray\TypedCollection;

final class ReportsListQueryOrdering extends TypedCollection
{
    protected QueryOrdering $type;
}
