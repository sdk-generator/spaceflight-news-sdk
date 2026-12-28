<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Report;
use \TypedArray\TypedCollection;

final class ReportArray extends TypedCollection
{
    protected Report $type;
}
