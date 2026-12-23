<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Launch;
use \TypedArray\TypedCollection;

final class ArticleLaunches extends TypedCollection
{
    protected Launch $type;
}
