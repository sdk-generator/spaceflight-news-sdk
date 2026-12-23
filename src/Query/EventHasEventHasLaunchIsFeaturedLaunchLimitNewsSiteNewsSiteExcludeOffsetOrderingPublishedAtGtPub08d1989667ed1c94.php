<?php
declare(strict_types=1);

namespace SpaceflightNewsSDK\Query;

use \SDKRuntime\Request\QueryParams;
use \SpaceflightNewsSDK\Collections\{
    EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPubbb21ad90598bc159,
    Integers, Strings
};

final class EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPub08d1989667ed1c94 extends QueryParams
{
    protected const array CSV = [
        'event',
        'launch',
        'ordering',
    ];

    public Integers $event;

    public bool $has_event;

    public bool $has_launch;

    public bool $is_featured;

    public Strings $launch;

    public int $limit;

    public string $news_site;

    public string $news_site_exclude;

    public int $offset;

    public EventHasEventHasLaunchIsFeaturedLaunchLimitNewsSiteNewsSiteExcludeOffsetOrderingPublishedAtGtPubbb21ad90598bc159 $ordering;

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
