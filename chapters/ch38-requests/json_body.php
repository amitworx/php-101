<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
$headers = ['Content-Type' => 'application/json'];

echo $site->send('POST', '/json.php', $headers, '{"name":"Lamp","price":799}'), "\n";
echo $site->send('POST', '/json.php', $headers, '{"name":');
