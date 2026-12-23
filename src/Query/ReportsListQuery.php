<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SpaceflightNewsSDK\Collections\ReportsListQueryOrdering;

final class ReportsListQuery extends QueryParams
{
    protected const array CSV = [
        'ordering',
    ];

    public int $limit;

    public string $news_site;

    public string $news_site_exclude;

    public int $offset;

    public ReportsListQueryOrdering $ordering;

    public string $published_at_gt;

    public string $published_at_gte;

    public string $published_at_lt;

    public string $published_at_lte;

    public string $search;

    public string $summary_contains;

    public string $summary_contains_all;

    public string $summary_contains_one;

    public string $title_contains;

    public string $title_contains_all;

    public string $title_contains_one;

    public string $updated_at_gt;

    public string $updated_at_gte;

    public string $updated_at_lt;

    public string $updated_at_lte;
}
