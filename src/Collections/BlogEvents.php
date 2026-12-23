<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Collections;

use \SpaceflightNewsSDK\DTOs\Event;
use \TypedArray\TypedCollection;

final class BlogEvents extends TypedCollection
{
    protected Event $type;
}
