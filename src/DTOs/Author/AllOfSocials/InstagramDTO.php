<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs\Author\AllOfSocials;

final class InstagramDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 200,
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'maxLength' => 0,
            ],
        ],
    ];
}
