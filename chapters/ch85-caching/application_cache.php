<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/Cache.php';

$redis = new Predis\Client('tcp://127.0.0.1:6391');
$cache = new Cache($redis, 'ch85:' . bin2hex(random_bytes(4)) . ':');

$price = 799;
$load = function () use (&$price): array {
    echo "  (asking the database)\n";

    return ['name' => 'Lamp', 'price' => $price];
};
$show = fn () => print('Price: ' . $cache->remember('product:7', 300, $load)['price'] . "\n");

$show();
$show();
$price = 699;
echo "The price has changed\n";
$show();
$cache->forget('product:7');
echo "The entry was thrown away\n";
$show();
