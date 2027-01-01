<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

$first = $site->get('/prices.php');
echo $first, "\n";

$second = $site->get('/prices.php', ['If-None-Match' => $first->header('ETag')]);
echo $second;
