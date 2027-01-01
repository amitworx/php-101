<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

echo $site->get('/lamp.php', ['Accept' => 'text/html']), "\n";
echo $site->get('/lamp.php', ['Accept' => 'application/json']);
