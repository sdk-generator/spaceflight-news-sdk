<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Api\V4;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SpaceflightNewsSDK\SpaceflightNewsSDK;
use \SpaceflightNewsSDK\DTOs\Info;

final class InfoApi extends SpaceflightNewsSDK
{
    public static function get(
        ?Connector $connector = null,
    ): Info {
        return self::call(
            method: Methods::GET,
            uri: '/v4/info/',
            requirements: [
                [],
            ],
            responses: [200 => Info::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
