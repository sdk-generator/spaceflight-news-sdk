<?php

declare(strict_types=1);

namespace SpaceflightNewsSDK\Params\Query\V4\Reports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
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
        'ordering' => 'csv',
    ];

    protected const array VALIDATION = [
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
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $ordering
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $news_site = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $news_site_exclude = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $ordering = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_gt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_gte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_lt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $published_at_lte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains_all = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $summary_contains_one = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains_all = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title_contains_one = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_gt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_gte = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_lt = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $updated_at_lte = \SDKGenerator\Runtime\Omitted::Value)
    {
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
