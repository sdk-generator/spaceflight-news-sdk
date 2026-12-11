<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

final class Info extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'news_sites',
        'version',
    ];

    public \TypedArray\StringArray $news_sites;
    public string $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'news_sites' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->news_sites = $list : parent::assignMember($name, $value),
            'version' => is_string($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
