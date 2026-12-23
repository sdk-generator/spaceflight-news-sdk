<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTO\Launch;
use \TypedArray\TypedCollection;

final class BlogLaunches extends TypedCollection
{
    protected Launch $type;
}
