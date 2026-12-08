<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Params\Query\V4\Articles;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'event' => 'event',
            'has_event' => 'has_event',
            'has_launch' => 'has_launch',
            'is_featured' => 'is_featured',
            'launch' => 'launch',
            'limit' => 'limit',
            'news_site' => 'news_site',
            'news_site_exclude' => 'news_site_exclude',
            'offset' => 'offset',
            'ordering' => 'ordering',
            'published_at_gt' => 'published_at_gt',
            'published_at_gte' => 'published_at_gte',
            'published_at_lt' => 'published_at_lt',
            'published_at_lte' => 'published_at_lte',
            'search' => 'search',
            'summary_contains' => 'summary_contains',
            'summary_contains_all' => 'summary_contains_all',
            'summary_contains_one' => 'summary_contains_one',
            'title_contains' => 'title_contains',
            'title_contains_all' => 'title_contains_all',
            'title_contains_one' => 'title_contains_one',
            'updated_at_gt' => 'updated_at_gt',
            'updated_at_gte' => 'updated_at_gte',
            'updated_at_lt' => 'updated_at_lt',
            'updated_at_lte' => 'updated_at_lte',
        ],
    ];

    protected const array SERIALIZATION = [
        'event' => 'csv',
        'launch' => 'csv',
        'ordering' => 'csv',
    ];

    protected const array VALIDATION = [
        'event' => [
            'items' => [
                'type' => 'int',
                'rules' => [],
            ],
        ],
        'launch' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'ordering' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        '-published_at',
                        '-updated_at',
                        'published_at',
                        'updated_at',
                    ],
                ],
            ],
        ],
    ];

    /** @var list<int>|null */
    public ?array $event;
    public ?bool $has_event;
    public ?bool $has_launch;
    public ?bool $is_featured;
    /** @var list<string>|null */
    public ?array $launch;
    public ?int $limit;
    public ?string $news_site;
    public ?string $news_site_exclude;
    public ?int $offset;
    /** @var list<string>|null */
    public ?array $ordering;
    public ?string $published_at_gt;
    public ?string $published_at_gte;
    public ?string $published_at_lt;
    public ?string $published_at_lte;
    public ?string $search;
    public ?string $summary_contains;
    public ?string $summary_contains_all;
    public ?string $summary_contains_one;
    public ?string $title_contains;
    public ?string $title_contains_all;
    public ?string $title_contains_one;
    public ?string $updated_at_gt;
    public ?string $updated_at_gte;
    public ?string $updated_at_lt;
    public ?string $updated_at_lte;

    /**
     * @param list<int>|null|\SDKGenerator\Runtime\Omitted $event
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $launch
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ordering
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $event = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $has_event = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $has_launch = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $is_featured = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $launch = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $news_site = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $news_site_exclude = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $ordering = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_gt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_gte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_lt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_lte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains_all = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains_one = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains_all = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains_one = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_gt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_gte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_lt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_lte = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($event !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->event = $event;
        }
        if ($has_event !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_event = $has_event;
        }
        if ($has_launch !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->has_launch = $has_launch;
        }
        if ($is_featured !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_featured = $is_featured;
        }
        if ($launch !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->launch = $launch;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($news_site !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->news_site = $news_site;
        }
        if ($news_site_exclude !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->news_site_exclude = $news_site_exclude;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($ordering !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ordering = $ordering;
        }
        if ($published_at_gt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->published_at_gt = $published_at_gt;
        }
        if ($published_at_gte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->published_at_gte = $published_at_gte;
        }
        if ($published_at_lt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->published_at_lt = $published_at_lt;
        }
        if ($published_at_lte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->published_at_lte = $published_at_lte;
        }
        if ($search !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->search = $search;
        }
        if ($summary_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->summary_contains = $summary_contains;
        }
        if ($summary_contains_all !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->summary_contains_all = $summary_contains_all;
        }
        if ($summary_contains_one !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->summary_contains_one = $summary_contains_one;
        }
        if ($title_contains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->title_contains = $title_contains;
        }
        if ($title_contains_all !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->title_contains_all = $title_contains_all;
        }
        if ($title_contains_one !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->title_contains_one = $title_contains_one;
        }
        if ($updated_at_gt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updated_at_gt = $updated_at_gt;
        }
        if ($updated_at_gte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updated_at_gte = $updated_at_gte;
        }
        if ($updated_at_lt !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updated_at_lt = $updated_at_lt;
        }
        if ($updated_at_lte !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->updated_at_lte = $updated_at_lte;
        }
        $this->validateLevel('request');
    }
}
