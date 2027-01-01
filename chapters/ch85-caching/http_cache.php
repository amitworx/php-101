<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
$first = $site->get('/news.php');
echo "$first->status, ", strlen($first->body), ' bytes, ETag ', $first->header('ETag'), "\n";
$second = $site->get('/news.php', ['If-None-Match' => $first->header('ETag')]);
echo "$second->status, ", strlen($second->body), " bytes\n";
