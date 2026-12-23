<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTO\Report;
use \TypedArray\TypedCollection;

final class PaginatedReportListResults extends TypedCollection
{
    protected Report $type;
}
