<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\DTOs;

final class Author extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 250,
        ],
    ];

    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    public ?\SpaceflightNewsSDK\DTOs\Author\SocialsDTO $socials;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'socials' => $value === null || $value instanceof \stdClass ? $this->socials = $value === null ? null : new \SpaceflightNewsSDK\DTOs\Author\SocialsDTO($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
