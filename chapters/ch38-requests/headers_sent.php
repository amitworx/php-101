<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$body = new Site(__DIR__ . '/site')->get('/too_late.php')->body;
echo preg_replace('~/\S*/|[A-Z]:\S*[/\\\\]~', '', $body);
