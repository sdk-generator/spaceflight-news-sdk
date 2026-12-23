<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\Enums\Ordering;
use \TypedArray\TypedCollection;

final class ReportsListQueryOrdering extends TypedCollection
{
    protected Ordering $type;
}
