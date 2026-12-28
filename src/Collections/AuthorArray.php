<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Author;
use \TypedArray\TypedCollection;

final class AuthorArray extends TypedCollection
{
    protected Author $type;
}
