<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
echo $site->post('/buy.php', ['product' => 'lamp']), "\n";
echo $site->get('/buy.php');
