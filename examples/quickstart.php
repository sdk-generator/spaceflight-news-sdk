<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \SDKRuntime\Connector;
use \SpaceflightNewsSDK\Api\V4\ArticlesApi;
use \SpaceflightNewsSDK\Query\V4\Articles\Get as ArticleQuery;

$connector = new Connector(ArticlesApi::SERVERS[0]['url'], http_errors: true);

$query = new ArticleQuery(['search' => 'starship', 'limit' => 5]);
$page = ArticlesApi::get($query, connector: $connector);
foreach ($page->results as $article) {
    echo $article->title, "\n";
}
